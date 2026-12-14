-- Script de creación de base de datos para el sistema de Gimnasio
-- Este script crea las tablas en el SERVIDOR de base de datos PostgreSQL

-- Crear base de datos (ejecutar como superusuario)
-- CREATE DATABASE gimnasio_db;
-- \c gimnasio_db;

-- Tabla de Miembros
CREATE TABLE IF NOT EXISTS members (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    registration_date DATE NOT NULL DEFAULT CURRENT_DATE,
    status VARCHAR(20) DEFAULT 'active' CHECK (status IN ('active', 'inactive', 'suspended')),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de Clases
CREATE TABLE IF NOT EXISTS classes (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    instructor VARCHAR(100) NOT NULL,
    schedule_time TIME NOT NULL,
    schedule_days VARCHAR(50) NOT NULL, -- Ej: 'Lunes, Miércoles, Viernes'
    capacity INTEGER NOT NULL CHECK (capacity > 0),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de Tipos de Membresía
CREATE TABLE IF NOT EXISTS membership_types (
    id SERIAL PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    price DECIMAL(10, 2) NOT NULL CHECK (price >= 0),
    duration_days INTEGER NOT NULL CHECK (duration_days > 0),
    description TEXT
);

-- Tabla de Pagos
CREATE TABLE IF NOT EXISTS payments (
    id SERIAL PRIMARY KEY,
    member_id INTEGER NOT NULL REFERENCES members(id) ON DELETE CASCADE,
    membership_type_id INTEGER NOT NULL REFERENCES membership_types(id),
    amount DECIMAL(10, 2) NOT NULL CHECK (amount >= 0),
    payment_date DATE NOT NULL DEFAULT CURRENT_DATE,
    payment_method VARCHAR(50) DEFAULT 'cash' CHECK (payment_method IN ('cash', 'card', 'transfer')),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insertar datos de ejemplo para tipos de membresía
INSERT INTO membership_types (name, price, duration_days, description) VALUES
    ('Mensual', 50.00, 30, 'Membresía mensual estándar'),
    ('Trimestral', 135.00, 90, 'Membresía trimestral con descuento'),
    ('Anual', 500.00, 365, 'Membresía anual con máximo descuento')
ON CONFLICT (name) DO NOTHING;

-- Insertar datos de ejemplo
INSERT INTO members (name, email, phone, registration_date) VALUES
    ('Juan Pérez', 'juan.perez@email.com', '0987654321', '2024-01-15'),
    ('María García', 'maria.garcia@email.com', '0987654322', '2024-02-20'),
    ('Carlos López', 'carlos.lopez@email.com', '0987654323', '2024-03-10')
ON CONFLICT (email) DO NOTHING;

INSERT INTO classes (name, instructor, schedule_time, schedule_days, capacity, description) VALUES
    ('Yoga Matutino', 'Ana Martínez', '08:00:00', 'Lunes, Miércoles, Viernes', 20, 'Clase de yoga para principiantes'),
    ('CrossFit', 'Pedro Rodríguez', '18:00:00', 'Martes, Jueves, Sábado', 15, 'Entrenamiento de alta intensidad'),
    ('Pilates', 'Laura Sánchez', '10:00:00', 'Lunes, Miércoles, Viernes', 18, 'Clase de pilates para fortalecimiento')
ON CONFLICT DO NOTHING;

-- ============================================================================
-- Módulos adicionales del sistema de Gimnasio
-- ============================================================================

-- 1. Tabla de Servicios Adicionales
CREATE TABLE IF NOT EXISTS services (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10, 2) NOT NULL CHECK (price >= 0),
    duration_minutes INTEGER NOT NULL CHECK (duration_minutes > 0),
    description TEXT,
    status VARCHAR(20) DEFAULT 'active' CHECK (status IN ('active', 'inactive')),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Tabla de Lockers / Casilleros
CREATE TABLE IF NOT EXISTS lockers (
    id SERIAL PRIMARY KEY,
    locker_number VARCHAR(20) NOT NULL UNIQUE,
    size VARCHAR(20) NOT NULL DEFAULT 'medium' CHECK (size IN ('small', 'medium', 'large')),
    location VARCHAR(100) NOT NULL,
    member_id INTEGER REFERENCES members(id) ON DELETE SET NULL,
    assigned_date DATE,
    status VARCHAR(20) DEFAULT 'available' CHECK (status IN ('available', 'occupied', 'maintenance')),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Tabla de Rutinas de Entrenamiento
CREATE TABLE IF NOT EXISTS workout_routines (
    id SERIAL PRIMARY KEY,
    member_id INTEGER NOT NULL REFERENCES members(id) ON DELETE CASCADE,
    name VARCHAR(100) NOT NULL,
    goal VARCHAR(100) NOT NULL,
    difficulty VARCHAR(20) NOT NULL DEFAULT 'intermediate' CHECK (difficulty IN ('beginner', 'intermediate', 'advanced')),
    days_per_week INTEGER NOT NULL CHECK (days_per_week BETWEEN 1 AND 7),
    exercises TEXT NOT NULL,
    status VARCHAR(20) DEFAULT 'active' CHECK (status IN ('active', 'completed', 'paused')),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. Tabla de Planes de Dieta / Nutrición
CREATE TABLE IF NOT EXISTS diet_plans (
    id SERIAL PRIMARY KEY,
    member_id INTEGER NOT NULL REFERENCES members(id) ON DELETE CASCADE,
    name VARCHAR(100) NOT NULL,
    goal VARCHAR(100) NOT NULL,
    daily_calories INTEGER NOT NULL CHECK (daily_calories > 0),
    monday_menu TEXT NOT NULL,
    tuesday_menu TEXT NOT NULL,
    wednesday_menu TEXT NOT NULL,
    thursday_menu TEXT NOT NULL,
    friday_menu TEXT NOT NULL,
    saturday_menu TEXT NOT NULL,
    sunday_menu TEXT NOT NULL,
    notes TEXT,
    status VARCHAR(20) DEFAULT 'active' CHECK (status IN ('active', 'inactive')),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 5. Tabla de Registro de Accesos
CREATE TABLE IF NOT EXISTS access_logs (
    id SERIAL PRIMARY KEY,
    member_id INTEGER NOT NULL REFERENCES members(id) ON DELETE CASCADE,
    entry_time TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    exit_time TIMESTAMP,
    access_zone VARCHAR(50) NOT NULL DEFAULT 'Área Principal',
    access_status VARCHAR(20) NOT NULL DEFAULT 'granted' CHECK (access_status IN ('granted', 'denied')),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 6. Tabla de Productos / Tienda del Gimnasio
CREATE TABLE IF NOT EXISTS products (
    id SERIAL PRIMARY KEY,
    sku VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10, 2) NOT NULL CHECK (price >= 0),
    stock INTEGER NOT NULL DEFAULT 0 CHECK (stock >= 0),
    description TEXT,
    status VARCHAR(20) DEFAULT 'available' CHECK (status IN ('available', 'out_of_stock', 'discontinued')),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Datos de ejemplo: Servicios Adicionales
INSERT INTO services (name, category, price, duration_minutes, description, status) VALUES
    ('Entrenamiento Personalizado', 'Entrenamiento', 35.00, 60, 'Sesión individual 1 a 1 con entrenador certificado', 'active'),
    ('Evaluación Nutricional Completa', 'Nutrición', 45.00, 45, 'Análisis de composición corporal y plan alimenticio inicial', 'active'),
    ('Masaje Deportivo de Recuperación', 'Bienestar', 40.00, 50, 'Masaje descontracturante para recuperación post-entrenamiento', 'active')
ON CONFLICT (name) DO NOTHING;

-- Datos de ejemplo: Lockers / Casilleros
INSERT INTO lockers (locker_number, size, location, member_id, assigned_date, status, notes) VALUES
    ('L-101', 'medium', 'Vestuario Hombres - Planta Baja', (SELECT id FROM members WHERE email = 'juan.perez@email.com'), '2024-03-01', 'occupied', 'Asignado con candado digital'),
    ('L-205', 'large', 'Vestuario Mujeres - Planta Baja', (SELECT id FROM members WHERE email = 'maria.garcia@email.com'), '2024-03-05', 'occupied', 'Casillero amplio para equipo deportivo'),
    ('L-310', 'small', 'Zona Cardio - Segundo Piso', NULL, NULL, 'available', 'Disponible para asignación inmediata')
ON CONFLICT (locker_number) DO NOTHING;

-- Datos de ejemplo: Rutinas de Entrenamiento
INSERT INTO workout_routines (member_id, name, goal, difficulty, days_per_week, exercises, status)
SELECT m.id, v.name, v.goal, v.difficulty, v.days_per_week, v.exercises, v.status
FROM (VALUES
    ('juan.perez@email.com', 'Hipertrofia Tren Superior e Inferior', 'Ganancia muscular', 'intermediate', 4, 'Día 1: Press banca 4x10, Remo con barra 4x10, Press militar 3x12. Día 2: Sentadilla 4x8, Peso muerto rumano 4x10, Prensa 3x12.', 'active'),
    ('maria.garcia@email.com', 'Acondicionamiento Funcional', 'Tonificación y resistencia', 'beginner', 3, 'Circuito: Sentadillas con peso corporal 3x15, Plancha 3x45s, Zancadas 3x12, Remo con banda 3x15.', 'active'),
    ('carlos.lopez@email.com', 'Fuerza Avanzada 5x5', 'Fuerza máxima', 'advanced', 5, 'Sentadilla trasera 5x5, Press banca 5x5, Peso muerto convencional 5x5, Dominadas lastradas 4x8.', 'active')
) AS v(email, name, goal, difficulty, days_per_week, exercises, status)
JOIN members m ON m.email = v.email
WHERE NOT EXISTS (
    SELECT 1 FROM workout_routines wr WHERE wr.member_id = m.id AND wr.name = v.name
);

-- Datos de ejemplo: Planes de Dieta
INSERT INTO diet_plans (
    member_id, name, goal, daily_calories,
    monday_menu, tuesday_menu, wednesday_menu, thursday_menu, friday_menu, saturday_menu, sunday_menu,
    notes, status
)
SELECT m.id, v.name, v.goal, v.daily_calories,
       v.monday_menu, v.tuesday_menu, v.wednesday_menu, v.thursday_menu, v.friday_menu, v.saturday_menu, v.sunday_menu,
       v.notes, v.status
FROM (VALUES
    (
        'juan.perez@email.com',
        'Plan Volumen Limpio',
        'Aumento de masa muscular',
        2600,
        'Desayuno: Avena con claras y plátano | Almuerzo: Pollo con arroz integral y brócoli | Cena: Salmón con camote',
        'Desayuno: Tostadas integrales con huevos y aguacate | Almuerzo: Carne magra con pasta | Cena: Pechuga de pavo con ensalada',
        'Desayuno: Batido de proteína con avena | Almuerzo: Atún con quinoa y vegetales | Cena: Tortilla de espinaca con pollo',
        'Desayuno: Panqueques de avena y fruta | Almuerzo: Pollo al horno con papas | Cena: Merluza con arroz blanco',
        'Desayuno: Yogur griego con granola y nueces | Almuerzo: Ternera salteada con arroz | Cena: Huevos revueltos con ensalada',
        'Desayuno: Huevos rancheros con pan integral | Almuerzo: Pechuga a la plancha con puré | Cena: Tacos de pollo saludables',
        'Desayuno: Avena proteica con frutos rojos | Almuerzo: Pescado al vapor con vegetales | Cena: Sopa de pollo y verduras',
        'Mantener hidratación mínima de 3 litros de agua diarios',
        'active'
    ),
    (
        'maria.garcia@email.com',
        'Plan Déficit Balanceado',
        'Pérdida de grasa corporal',
        1800,
        'Desayuno: Yogur griego con chía y fresas | Almuerzo: Ensalada de pollo a la plancha | Cena: Crema de calabacín con atún',
        'Desayuno: Claras revueltas con espinaca | Almuerzo: Pescado blanco con espárragos | Cena: Pechuga de pavo con ensalada verde',
        'Desayuno: Avena cocida con canela y manzana | Almuerzo: Bowl de quinoa y garbanzos | Cena: Salmón a la plancha con brócoli',
        'Desayuno: Batido verde con proteína | Almuerzo: Pechuga de pollo con calabaza | Cena: Tortilla francesa con tomate',
        'Desayuno: Tostada integral con queso fresco | Almuerzo: Lentejas con vegetales | Cena: Filete de merluza con judías verdes',
        'Desayuno: Fruta picada con almendras | Almuerzo: Pollo al curry ligero con arroz | Cena: Ensalada caprese con pavo',
        'Desayuno: Huevos poché con aguacate | Almuerzo: Trucha al horno con ensalada | Cena: Caldo de verduras con pollo',
        'Evitar azúcares refinados y priorizar proteína en cada comida',
        'active'
    ),
    (
        'carlos.lopez@email.com',
        'Plan Rendimiento Deportivo',
        'Energía y recuperación',
        2900,
        'Desayuno: Avena con leche, plátano y mantequilla de maní | Almuerzo: Pasta integral con carne molida | Cena: Salmón con arroz',
        'Desayuno: Huevos con pan integral y jugo natural | Almuerzo: Pollo teriyaki con arroz jazmín | Cena: Atún con papas al horno',
        'Desayuno: Batido energético de frutas y proteína | Almuerzo: Lomo de res con puré de camote | Cena: Pechuga con vegetales salteados',
        'Desayuno: Panqueques integrales con miel | Almuerzo: Arroz con pollo y aguacate | Cena: Filete de pescado con quinoa',
        'Desayuno: Yogur griego con avena y arándanos | Almuerzo: Carne asada con yuca | Cena: Omelette de vegetales con pavo',
        'Desayuno: Tostadas con aguacate y huevos | Almuerzo: Pasta con atún y aceite de oliva | Cena: Pollo a la parrilla con ensalada',
        'Desayuno: Avena proteica con frutos secos | Almuerzo: Pescado al horno con arroz | Cena: Sándwich integral de pavo',
        'Consumir carbohidratos complejos 90 minutos antes del entrenamiento',
        'active'
    )
) AS v(email, name, goal, daily_calories, monday_menu, tuesday_menu, wednesday_menu, thursday_menu, friday_menu, saturday_menu, sunday_menu, notes, status)
JOIN members m ON m.email = v.email
WHERE NOT EXISTS (
    SELECT 1 FROM diet_plans dp WHERE dp.member_id = m.id AND dp.name = v.name
);

-- Datos de ejemplo: Registro de Accesos
INSERT INTO access_logs (member_id, entry_time, exit_time, access_zone, access_status, notes)
SELECT m.id, v.entry_time, v.exit_time, v.access_zone, v.access_status, v.notes
FROM (VALUES
    ('juan.perez@email.com', TIMESTAMP '2024-03-15 07:30:00', TIMESTAMP '2024-03-15 09:00:00', 'Área de Pesas', 'granted', 'Ingreso con tarjeta RFID'),
    ('maria.garcia@email.com', TIMESTAMP '2024-03-15 08:15:00', TIMESTAMP '2024-03-15 09:30:00', 'Sala de Yoga y Pilates', 'granted', 'Asistencia a clase matutina'),
    ('carlos.lopez@email.com', TIMESTAMP '2024-03-15 18:00:00', NULL, 'Zona CrossFit', 'granted', 'Entrenamiento vespertino en curso')
) AS v(email, entry_time, exit_time, access_zone, access_status, notes)
JOIN members m ON m.email = v.email
WHERE NOT EXISTS (
    SELECT 1 FROM access_logs al WHERE al.member_id = m.id AND al.entry_time = v.entry_time
);

-- Datos de ejemplo: Productos / Tienda del Gimnasio
INSERT INTO products (sku, name, category, price, stock, description, status) VALUES
    ('SUP-WHEY-001', 'Proteína Whey Isolate 2 lb', 'Suplementos', 58.50, 25, 'Proteína aislada de suero sabor chocolate, 25g de proteína por porción', 'available'),
    ('ACC-GUAN-002', 'Guantes de Entrenamiento Pro', 'Accesorios', 18.00, 40, 'Guantes acolchados con soporte de muñeca para levantamiento de pesas', 'available'),
    ('BEB-ISO-003', 'Bebida Isotónica Energética 500 ml', 'Bebidas', 2.75, 80, 'Bebida hidratante con electrolitos para reposición durante el entrenamiento', 'available')
ON CONFLICT (sku) DO NOTHING;


