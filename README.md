



# 🚌 TransCopacabana - Sistema de Detección Visual de Somnolencia

Sistema web inteligente para monitoreo y detección de somnolencia en conductores de transporte público, desarrollado con **Laravel 8** y **AdminLTE**.

## ✨ Características Principales

- 👁️ **Detección Visual de Somnolencia** - Monitoreo en tiempo real del estado de alerta de conductores
- 👥 **Sistema de Roles** - Admin, Supervisor, Conductor y Usuario con dashboards específicos
- 📊 **Estadísticas Avanzadas** - Gráficas interactivas con Chart.js y análisis temporal
- 🚨 **Alertas Inteligentes** - Notificaciones automáticas por eventos de fatiga
- 📱 **Diseño Responsivo** - Interfaz moderna compatible con dispositivos móviles
- 🔒 **Autenticación Segura** - Sistema de login con control de acceso por roles

## 🛠️ Tecnologías

- **Backend:** Laravel 8.28.1 + PHP 8.1
- **Frontend:** AdminLTE 3.15.1 + Bootstrap 4
- **Base de Datos:** MySQL
- **Gráficas:** Chart.js + ChartJS Plugin DataLabels
- **Autenticación:** Laravel Auth + Middleware personalizado

## 🚀 Instalación

```bash
# Clonar repositorio
git clone https://github.com/usuario/admin-detector-visual.git

# Instalar dependencias
composer install
npm install

# Configurar base de datos
cp .env.example .env
php artisan key:generate

# Migrar y poblar base de datos
php artisan migrate
php artisan db:seed

# Levantar servidor
php artisan serve
```

## 🎯 Funcionalidades por Rol

### 👨‍💼 Administrador
- Gestión completa de usuarios y roles
- Configuración del sistema
- Reportes generales de la flota

### 👥 Supervisor  
- Monitoreo de conductores en tiempo real
- Alertas de somnolencia de la flota
- Seguimiento de vehículos y rutas

### 🚌 Conductor
- Dashboard personal con estadísticas individuales
- Historial de eventos de somnolencia
- Gráficas de rendimiento por mes/año
- Estado del vehículo asignado

### 👤 Usuario Regular
- Consulta de estado del servicio
- Información de rutas y horarios
- Sistema de reportes de incidencias

## 📈 Sistema de Monitoreo

El sistema detecta y registra:
- **Ojos Cerrados** (70% de eventos)
- **Parpadeo Lento** (15% de eventos)  
- **Cabeza Ladeada** (10% de eventos)
- **Somnolencia General** (5% de eventos)

## 🔑 Credenciales de Prueba

- **Admin:** `admin@transcopa.com` / `admin123`
- **Supervisor:** `supervisor@transcopa.com` / `supervisor123`
- **Conductor:** `conductor1@transcopa.com` / `conductor123`
- **Usuario:** `usuario@transcopa.com` / `usuario123`

---

> **TransCopacabana** - Tecnología al servicio de la seguridad vial 🚌💙