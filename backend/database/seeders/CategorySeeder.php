<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'slug' => 'matematicas',
                'name' => 'Matemáticas',
                'description' => 'Calculadoras y utilidades para resolver operaciones cotidianas y académicas.',
                'icon' => 'calculator',
                'sort_order' => 1,
                'meta_title' => 'Herramientas de matemáticas gratuitas',
                'meta_description' => 'Calculadoras y utilidades matemáticas online y gratuitas para estudiantes y profesionales.',
            ],
            [
                'slug' => 'conversores',
                'name' => 'Conversores',
                'description' => 'Convierte unidades, medidas y valores de forma rápida y sencilla.',
                'icon' => 'arrows-right-left',
                'sort_order' => 2,
                'meta_title' => 'Conversores online gratuitos',
                'meta_description' => 'Conversores de unidades y medidas gratuitos, rápidos y sin registro.',
            ],
            [
                'slug' => 'texto',
                'name' => 'Texto',
                'description' => 'Herramientas para contar, analizar y transformar texto.',
                'icon' => 'document-text',
                'sort_order' => 3,
                'meta_title' => 'Herramientas de texto online',
                'meta_description' => 'Utilidades gratuitas para contar palabras, caracteres y transformar texto online.',
            ],
            [
                'slug' => 'seguridad',
                'name' => 'Seguridad',
                'description' => 'Utilidades para generar datos seguros y proteger tus cuentas.',
                'icon' => 'lock-closed',
                'sort_order' => 4,
                'meta_title' => 'Herramientas de seguridad online',
                'meta_description' => 'Generadores y utilidades de seguridad gratuitas que funcionan directamente en tu navegador.',
            ],
            [
                'slug' => 'desarrollo',
                'name' => 'Desarrollo',
                'description' => 'Utilidades prácticas para desarrolladores: regex, SQL, JSON/CSV, CSS, colores, UUID, timestamps y HTML.',
                'icon' => 'code-bracket',
                'sort_order' => 5,
                'meta_title' => 'Herramientas para desarrolladores',
                'meta_description' => 'Utilidades online gratuitas para desarrollo web: regex, SQL, JSON, CSV, CSS, colores, UUID, timestamps y HTML.',
            ],
            [
                'slug' => 'finanzas',
                'name' => 'Finanzas',
                'description' => 'Calculadoras para préstamos, interés compuesto, salario neto, cuotas, ahorro, rentabilidad, propinas e inflación.',
                'icon' => 'banknotes',
                'sort_order' => 6,
                'meta_title' => 'Herramientas financieras online gratuitas',
                'meta_description' => 'Calculadoras financieras online gratis: préstamos, interés compuesto, salario neto, cuotas, ahorro, rentabilidad, propinas e inflación.',
            ],
            [
                'slug' => 'imagen',
                'name' => 'Imagen',
                'description' => 'Herramientas para comprimir, redimensionar, convertir y recortar imágenes.',
                'icon' => 'photo',
                'sort_order' => 7,
                'meta_title' => 'Herramientas de imagen online gratuitas',
                'meta_description' => 'Comprime, redimensiona, convierte y recorta imágenes online. Gratis, rápido y sin registro.',
            ],
            [
                'slug' => 'pdf',
                'name' => 'PDF',
                'description' => 'Herramientas para unir, dividir, rotar, extraer páginas y convertir documentos PDF.',
                'icon' => 'document-text',
                'sort_order' => 8,
                'meta_title' => 'Herramientas PDF online gratuitas',
                'meta_description' => 'Une, divide, rota, extrae páginas y convierte PDF a imágenes o imágenes a PDF online. Gratis y sin registro.',
            ],
            [
                'slug' => 'productividad',
                'name' => 'Productividad',
                'description' => 'Cronómetros, temporizadores, calendarios y calculadoras para organizar tu tiempo.',
                'icon' => 'clock',
                'sort_order' => 9,
                'meta_title' => 'Herramientas de productividad online gratuitas',
                'meta_description' => 'Cronómetros, temporizadores, Pomodoro, calculadoras de fechas, calendarios y horas trabajadas online. Gratis y sin registro.',
            ],
            [
                'slug' => 'estudiantes',
                'name' => 'Estudiantes',
                'description' => 'Herramientas gratis para estudiantes: notas, promedio ponderado, fichas de estudio, tiempo de lectura, citas APA, tabla periódica, números romanos y notación científica.',
                'icon' => 'academic-cap',
                'sort_order' => 10,
                'meta_title' => 'Herramientas para estudiantes online gratis',
                'meta_description' => 'Calculadora de notas, promedio ponderado, fichas de estudio, citas APA, tabla periódica, números romanos y más herramientas gratis para estudiantes.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                [...$category, 'is_active' => true],
            );
        }
    }
}
