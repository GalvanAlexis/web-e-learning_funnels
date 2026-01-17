# 📄 Estado del Proyecto: Agostina Selva Studio

---

## 🛠️ Ficha Técnica

### **Backend / Framework**

- **Lenguaje:** PHP 8.2
- **Framework:** Laravel 12
- **Gestor de Dependencias:** Composer

### **Frontend**

- **Interactividad:** Livewire 3 & Alpine.js
- **Estilos:** Tailwind CSS
- **Vistas:** Blade Templates
- **HTTP Client:** Axios
- **Bundler:** Vite

### **Administración (CMS/Admin)**

- **Panel:** Filament 4.5

### **Base de Datos**

- **Motor:** SQLite (Desarrollo)

### **Integraciones**

- **Pagos:** Mercado Pago API (SDK DX-PHP)

### **Herramientas de Desarrollo**

- **Autenticación:** Laravel Breeze
- **Entorno:** Laravel Sail (Docker)
- **Calidad de Código:** Laravel Pint (Linting)
- **REPL:** Laravel Tinker
- **Utilidades:** Concurrently, PostCSS, Autoprefixer

---

## 💡 Recomendaciones Estratégicas

### 1. Estrategia de Hosting: ¿Cuenta de ella o tuya?

> **Recomendación AIDO:** Haz que ella tenga su propia cuenta de Hostinger.

- **Por qué:** Como consultora de negocios, debes transmitir transparencia. Si "Agostina Selva Studio" crece y tú no estás disponible, ella debe ser dueña de su dominio y hosting.
- **Tu Negocio:** Tú no ganas revendiendo hosting barato; tú ganas cobrando un _fee_ mensual de mantenimiento (**Soporte AIDO**) por gestionar ese servidor, hacer backups y actualizar el sistema.
- **El Dominio:** Cómpralo a nombre de ella. Eso genera confianza profesional inmediata.

### 2. Seguridad de Video (Esquema Recomendado)

El cliente pidió seguridad total. Tu esquema propuesto es correcto, pero hay que afinar la integración con Laravel.

- **Almacenamiento:** Cloudflare R2 (Compatible con S3, económico y sin costos de egreso).
- **Entrega (CDN):** Cloudflare Stream o R2 con _Signed URLs_ (URLs Firmadas).
- **Implementación en Laravel:**
    - No uses la URL pública del video en el `<video src="...">`.
    - Usa el método `Storage::temporaryUrl()` de Laravel configurado con el driver de S3 (apuntando a R2). Esto genera un enlace que expira en X minutos.

### 3. 🤔 ¿Qué debes pedirle a Agostina ahora?

Para avanzar con la configuración de pagos y legales, solicítale:

1.  **Credenciales de Mercado Pago:** Access Token y Public Key de producción.
2.  **Cuenta de PayPal/Stripe:** Si quiere vender internacionalmente.
3.  **Material Multimedia:** Videos originales y fotos de portada de los cursos.
4.  **Términos y Condiciones:** Texto legal básico (política de reembolso, privacidad).

---

## 📋 Checklist de Estado del Proyecto

Aquí tienes el balance actual de **AIDO Agencia WEB**.

### ✅ LO QUE TIENES (Infraestructura y Diseño)

- [x] **Identidad Visual:** Logo "Agostina Selva" y paleta (Dorado `#DAAD29`, Beige `#EAE9E7`, Marrón `#3E350E`).
- [x] **Backend Potente:** Laravel + PHP 8.2.
- [x] **Frontend Reactivo:** Livewire 3 + Alpine.js.
- [x] **Estilos:** Tailwind CSS configurado.
- [x] **Admin Panel:** Filament.
- [x] **Autenticación:** Laravel Breeze.
- [x] **Pagos Locales:** SDK de Mercado Pago integrado.

### ⚠️ LO QUE FALTA O DEBES CORREGIR (To-Do List)

- [x] **Cambiar Base de Datos (LISTO):** Se han creado las migraciones del LMS y el archivo [hostinger_setup.sql](file:///c:/Users/PC%20Blado/Desktop/AIDO/3-Proyectos/cursos_u%C3%B1as/database/hostinger_setup.sql) para MySQL.
- [x] **Integración de Cloudflare R2:** Instalado `league/flysystem-aws-s3-v3` y configurado `config/filesystems.php`.
- [x] **Configuración de Correo Transaccional:** Configurar Resend, Mailgun o Postmark para evitar SPAM. (Pendiente de elegir proveedor)
- [x] **Deploy Script:** Configurado `npm run build` y listo para Hostinger.
- [x] **Protección de Rutas (LISTO):** Middleware `enrollment` implementado y funcionando.

---

### 🚀 Próximos Pasos Recomendados

1. **Importar Base de Datos:** Usa el archivo `database/hostinger_setup.sql` en el phpMyAdmin de Hostinger.
2. **Configurar .env:** Descomenta la sección MySQL en tu `.env` y completa con los datos del servidor.
3. **Subir Archivos:** Realiza el despliegue asegurándote de ejecutar `npm run build` localmente o en el servidor.
