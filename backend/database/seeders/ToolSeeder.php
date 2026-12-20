<?php

namespace Database\Seeders;

use App\Enums\ToolStatus;
use App\Models\Category;
use App\Models\Tool;
use Illuminate\Database\Seeder;

class ToolSeeder extends Seeder
{
    public function run(): void
    {
        $categoryIds = Category::query()->pluck('id', 'slug');

        $tools = [
            [
                'category' => 'matematicas',
                'name' => 'Calculadora de porcentajes',
                'slug' => 'calculadora-de-porcentajes',
                'short_description' => 'Calcula porcentajes, descuentos, aumentos y variaciones de forma rápida.',
                'description' => '<p>Calcula el porcentaje de un número, qué porcentaje representa una cantidad sobre otra y cuánto aumenta o disminuye un valor con un descuento o incremento.</p><p>Ideal para estudiantes, compras, finanzas personales y tareas cotidianas.</p>',
                'how_to_use' => '<p>Elige el tipo de cálculo, introduce los valores solicitados y consulta el resultado al instante. La operación se realiza en tu navegador.</p>',
                'component_key' => 'percentage-calculator',
                'is_featured' => true,
                'sort_order' => 1,
                'search_keywords' => 'porcentaje, porcentajes, tanto por ciento, descuento, aumento, variación, calcular porcentaje',
                'meta_title' => 'Calculadora de porcentajes online y gratuita',
                'meta_description' => 'Calcula porcentajes, descuentos y aumentos online. Herramienta gratuita, rápida y sin registro.',
            ],
            [
                'category' => 'conversores',
                'name' => 'Conversor de unidades',
                'slug' => 'conversor-de-unidades',
                'short_description' => 'Convierte unidades de longitud, peso, temperatura y más en segundos.',
                'description' => '<p>Convierte valores entre diferentes unidades de medida con resultados inmediatos y precisos.</p><p>Una utilidad práctica para estudio, cocina, trabajo y proyectos técnicos.</p>',
                'how_to_use' => '<p>Selecciona las unidades de origen y destino, escribe el valor y obtén la conversión automáticamente.</p>',
                'component_key' => 'unit-converter',
                'is_featured' => true,
                'sort_order' => 2,
                'search_keywords' => 'conversor, unidades, medida, longitud, peso, temperatura, convertir unidades',
                'meta_title' => 'Conversor de unidades online gratuito',
                'meta_description' => 'Convierte unidades de longitud, peso y temperatura online. Gratis, rápido y sin registro.',
            ],
            [
                'category' => 'texto',
                'name' => 'Contador de palabras y caracteres',
                'slug' => 'contador-de-palabras-y-caracteres',
                'short_description' => 'Cuenta palabras, caracteres, oraciones y párrafos mientras escribes.',
                'description' => '<p>Analiza cualquier texto y consulta al instante cuántas palabras, caracteres, oraciones y párrafos contiene.</p><p>Útil para redactar trabajos académicos, publicaciones en redes sociales y contenidos con límite de extensión.</p>',
                'how_to_use' => '<p>Escribe o pega tu texto en el área de edición. Los contadores se actualizan automáticamente mientras escribes.</p>',
                'component_key' => 'word-counter',
                'is_featured' => true,
                'sort_order' => 3,
                'search_keywords' => 'contador, palabras, caracteres, texto, oraciones, párrafos, contar palabras',
                'meta_title' => 'Contador de palabras y caracteres online',
                'meta_description' => 'Cuenta palabras, caracteres, oraciones y párrafos online. Herramienta gratuita para escribir mejor.',
            ],
            [
                'category' => 'seguridad',
                'name' => 'Generador de contraseñas seguras',
                'slug' => 'generador-de-contrasenas-seguras',
                'short_description' => 'Genera contraseñas aleatorias y seguras con opciones personalizables.',
                'description' => '<p>Crea contraseñas robustas combinando mayúsculas, minúsculas, números y símbolos.</p><p>La contraseña se genera de forma aleatoria y segura. No se guarda ni se envía a ningún otro sitio.</p>',
                'how_to_use' => '<p>Elige la longitud y los tipos de caracteres, pulsa generar y copia la contraseña que prefieras.</p>',
                'component_key' => 'password-generator',
                'is_featured' => false,
                'sort_order' => 4,
                'search_keywords' => 'contraseña, contraseñas, password, generador, seguro, aleatorio, clave',
                'meta_title' => 'Generador de contraseñas seguras online',
                'meta_description' => 'Genera contraseñas seguras y aleatorias con opciones personalizables. Gratis y sin registro.',
            ],
            [
                'category' => 'desarrollo',
                'name' => 'Generador de slugs para URLs',
                'slug' => 'generador-de-slugs-para-urls',
                'short_description' => 'Convierte títulos y frases en slugs limpios para URLs y SEO.',
                'description' => '<p>Transforma cualquier título en un slug amigable para buscadores: minúsculas, sin acentos, con guiones y sin caracteres especiales.</p><p>Ideal para bloggers, desarrolladores y gestores de contenido.</p>',
                'how_to_use' => '<p>Escribe el título o frase original y copia el slug generado para usarlo en la URL de tu página.</p>',
                'component_key' => 'slug-generator',
                'is_featured' => false,
                'sort_order' => 5,
                'search_keywords' => 'slug, url, seo, generador, enlace, permalink, texto',
                'meta_title' => 'Generador de slugs para URLs online',
                'meta_description' => 'Convierte títulos en slugs amigables para URLs y SEO. Herramienta gratuita y online.',
            ],
            [
                'category' => 'desarrollo',
                'name' => 'Formateador JSON',
                'slug' => 'formateador-json',
                'short_description' => 'Formatea, valida y minifica JSON al instante, con sangría configurable.',
                'description' => '<p>Formatea JSON para hacerlo legible o minifícalo para reducir su tamaño. Valida la sintaxis y conserva acentos, emojis y estructuras anidadas.</p><p>Ideal para desarrolladores, pruebas de API y depuración de configuraciones.</p>',
                'how_to_use' => '<p>Pega tu JSON, elige la sangría de 2 espacios, 4 espacios o tabulador y pulsa Formatear o Minificar. Si hay un error de sintaxis, la herramienta te lo indicará.</p>',
                'component_key' => 'json-formatter',
                'is_featured' => false,
                'sort_order' => 6,
                'search_keywords' => 'json, formatear json, json formatter, minificar json, validar json, embellecer json, desarrollo',
                'meta_title' => 'Formateador JSON online gratuito',
                'meta_description' => 'Formatea, valida y minifica JSON online. Herramienta gratuita, rápida y sin registro.',
            ],
            [
                'category' => 'matematicas',
                'name' => 'Calculadora',
                'slug' => 'calculadora',
                'short_description' => 'Calculadora básica y rápida para sumas, restas, multiplicaciones, divisiones y porcentajes.',
                'description' => '<p>Resuelve operaciones básicas al instante con una calculadora sencilla y fácil de usar.</p><p>Incluye suma, resta, multiplicación, división, porcentajes, cambio de signo y borrado rápido. Funciona directamente en tu navegador.</p>',
                'how_to_use' => '<p>Toca los botones o usa tu teclado para escribir la operación. Pulsa el botón igual (=) o Enter para ver el resultado. Usa AC para empezar de nuevo.</p>',
                'component_key' => 'basic-calculator',
                'is_featured' => false,
                'sort_order' => 7,
                'search_keywords' => 'calculadora, calculadora basica, sumar, restar, multiplicar, dividir, porcentaje, operaciones',
                'meta_title' => 'Calculadora online gratis',
                'meta_description' => 'Usa una calculadora básica online para sumar, restar, multiplicar y dividir. Gratis, rápida y sin registro.',
            ],
            [
                'category' => 'matematicas',
                'name' => 'Calculadora científica',
                'slug' => 'calculadora-cientifica',
                'short_description' => 'Calculadora científica con trigonometría, logaritmos, potencias, raíces y factoriales.',
                'description' => '<p>Resuelve operaciones avanzadas con una calculadora científica completa y directa.</p><p>Incluye funciones trigonométricas, logaritmos, raíces, potencias, factoriales, paréntesis, constantes y modo de grados o radianes.</p>',
                'how_to_use' => '<p>Escribe la función y luego el valor entre paréntesis, por ejemplo sin(30), √(9) o log(100). Cambia entre DEG y RAD según necesites y pulsa igual (=) para calcular.</p>',
                'component_key' => 'scientific-calculator',
                'is_featured' => false,
                'sort_order' => 8,
                'search_keywords' => 'calculadora cientifica, trigonometria, seno, coseno, tangente, logaritmo, raiz cuadrada, potencia, factorial',
                'meta_title' => 'Calculadora científica online gratis',
                'meta_description' => 'Calculadora científica online con funciones trigonométricas, logaritmos, potencias y raíces. Gratis y sin registro.',
            ],
            [
                'category' => 'finanzas',
                'name' => 'Calculadora de interés',
                'slug' => 'calculadora-de-interes',
                'short_description' => 'Calcula el interés simple y compuesto de un capital según la tasa, el plazo y la capitalización.',
                'description' => '<p>Calcula cuánto dinero generará un capital con interés simple o interés compuesto.</p><p>Indica el monto inicial, la tasa anual, el plazo y, si eliges interés compuesto, la frecuencia de capitalización. Obtén el monto final y el interés ganado al instante.</p>',
                'how_to_use' => '<p>Elige interés simple o compuesto, escribe el monto inicial, la tasa anual y el plazo. En interés compuesto selecciona la capitalización y consulta el monto final y el interés ganado.</p>',
                'component_key' => 'interest-calculator',
                'is_featured' => false,
                'sort_order' => 9,
                'search_keywords' => 'interes, interes simple, interes compuesto, calculadora de interes, tasa de interes, capitalizacion, ahorro, inversion, prestamo, financiero',
                'meta_title' => 'Calculadora de interés simple y compuesto online',
                'meta_description' => 'Calcula el interés simple y compuesto de tu dinero según la tasa, el plazo y la capitalización. Gratis, rápida y sin registro.',
            ],
        ];

        foreach ($tools as $data) {
            $tool = Tool::firstOrNew(['slug' => $data['slug']]);

            $tool->fill([
                'category_id' => $categoryIds[$data['category']],
                'name' => $data['name'],
                'slug' => $data['slug'],
                'short_description' => $data['short_description'],
                'description' => $data['description'],
                'how_to_use' => $data['how_to_use'],
                'component_key' => $data['component_key'],
                'status' => ToolStatus::Published,
                'is_featured' => $data['is_featured'],
                'sort_order' => $data['sort_order'],
                'search_keywords' => $data['search_keywords'],
                'meta_title' => $data['meta_title'],
                'meta_description' => $data['meta_description'],
            ]);

            if ($tool->published_at === null) {
                $tool->published_at = now();
            }

            $tool->save();
        }
    }
}
