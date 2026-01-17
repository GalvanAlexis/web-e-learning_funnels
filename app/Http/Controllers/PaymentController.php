<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\FacturacionService;
use MercadoPago\Client\Preference\PreferenceClient;
use MercadoPago\MercadoPagoConfig;

class PaymentController extends Controller
{
    public function checkout($id)
    {
        $course = \App\Models\Course::findOrFail($id);

        // Find the "remaining" course for the order bump
        $otherCourse = \App\Models\Course::where('id', '!=', $id)
            ->where('is_active', true)
            ->first();

        return view('lms.checkout', compact('course', 'otherCourse'));
    }

    public function processPayment(Request $request)
    {
        $mainId = $request->input('course_id');
        $courseIds = [$mainId];

        // Check for order bump
        if ($request->has('add_on_id')) {
            $courseIds[] = $request->input('add_on_id');
        }

        $coursesToBuy = \App\Models\Course::whereIn('id', $courseIds)->get();
        $method = $request->input('payment_method');

        if ($method === 'mercadopago') {
            return $this->processMercadoPago($coursesToBuy);
        }

        // PayPal placeholder
        return redirect()->back()->with('error', 'PayPal integration coming soon.');
    }

    protected function processMercadoPago($courses)
    {
        // MP Configuration
        $token = env('MERCADOPAGO_ACCESS_TOKEN', 'TEST-YOUR-ACCESS-TOKEN');
        MercadoPagoConfig::setAccessToken($token);

        $client = new PreferenceClient();

        $items = [];
        foreach ($courses as $course) {
            $items[] = [
                "title" => $course['title'],
                "quantity" => 1,
                "unit_price" => (float) $course['price_ars'],
                "currency_id" => "ARS"
            ];
        }

        $preference = $client->create([
            "items" => $items,
            "back_urls" => [
                "success" => route('payment.success', ['course_ids' => $courses->pluck('id')->implode(',')]),
                "failure" => route('payment.failure'),
                "pending" => route('payment.pending')
            ],
            "auto_return" => "approved",
        ]);

        return redirect($preference->init_point);
    }

    public function success(Request $request, FacturacionService $facturacion)
    {
        $courseIdsString = $request->query('course_ids');
        $courseIds = explode(',', $courseIdsString);
        $courses = \App\Models\Course::whereIn('id', $courseIds)->get();

        // Get the first course for primary display (or handle multiple in the view)
        $course = $courses->first();

        // Generar Factura C (Simulado) para el total
        $total = $courses->sum('price_ars');
        $titulos = $courses->pluck('title')->implode(' + ');

        $factura = $facturacion->generarFacturaC([
            'cliente_nombre' => auth()->check() ? auth()->user()->name : 'Cliente Alumno',
            'curso_nombre' => $titulos,
            'monto' => $total,
            'moneda' => 'ARS'
        ]);

        // Autocreate Enrollments for testing/demo (only if logged in)
        if (auth()->check()) {
            foreach ($courses as $c) {
                \App\Models\Enrollment::updateOrCreate(
                    ['user_id' => auth()->id(), 'course_id' => $c->id],
                    [
                        'status' => 'completed',
                        'amount_paid' => $c->price_ars,
                        'currency' => 'ARS',
                        'payment_id' => $request->query('payment_id', 'TEST-' . time())
                    ]
                );
            }
        }

        return view('lms.success', compact('course', 'factura', 'courses'));
    }
}
