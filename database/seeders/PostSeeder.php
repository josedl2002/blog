<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::pluck('id', 'slug');

        $posts = [
            [
                'category' => 'noticias',
                'title' => 'Abrimos un nuevo colegio en La Guajira',
                'excerpt' => 'Más de 400 niños y niñas inician su año escolar en una nueva infraestructura educativa.',
                'content' => '<p>La Fundación Pies Descalzos celebró la apertura de un nuevo colegio en La Guajira, una infraestructura educativa con aulas dignas y materiales didácticos.</p><p>Más de 400 niños y niñas inician su año escolar con acceso a una educación de calidad, nutrición escolar y acompañamiento psicosocial.</p>',
                'cover_image' => 'https://images.unsplash.com/photo-1577896851231-70ef18881754?q=80&w=800&auto=format&fit=crop',
                'published_at' => '2026-08-12 09:00:00',
            ],
            [
                'category' => 'proyectos',
                'title' => 'Voluntariado: 200 jóvenes transforman su comunidad',
                'excerpt' => 'Una jornada de arte y recreación que dejó huella en los barrios de Quibdó.',
                'content' => '<p>En una jornada de arte y recreación, 200 jóvenes voluntarios transformaron los barrios de Quibdó, fortaleciendo el tejido social y el desarrollo local.</p><p>La actividad incluyó talleres de música, murales comunitarios y espacios de diálogo con las familias.</p>',
                'cover_image' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?q=80&w=800&auto=format&fit=crop',
                'published_at' => '2026-07-28 10:30:00',
            ],
            [
                'category' => 'nutricion',
                'title' => 'Resultados del programa de alimentación escolar',
                'excerpt' => 'Compartimos los logros y aprendizajes de nuestro programa nutricional del último semestre.',
                'content' => '<p>Compartimos los logros y aprendizajes de nuestro programa nutricional, que benefició a más de 15.000 estudiantes durante el último semestre.</p><p>La medición de impacto muestra mejoras en la asistencia escolar y el rendimiento académico de los beneficiarios.</p>',
                'cover_image' => 'https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?q=80&w=800&auto=format&fit=crop',
                'published_at' => '2026-07-15 08:00:00',
            ],
            [
                'category' => 'noticias',
                'title' => 'Nuevos talentos musicales en Quibdó',
                'excerpt' => 'La escuela de música de la fundación presenta su primera promoción de estudiantes.',
                'content' => '<p>La escuela de música de la Fundación Pies Descalzos en Quibdó presentó su primera promoción de estudiantes, quienes mostraron su talento en un concierto comunitario.</p><p>El programa busca fortalecer las habilidades artísticas y el sentido de pertenencia de los jóvenes de la región.</p>',
                'cover_image' => 'https://images.unsplash.com/photo-1516280440614-37939bbacd81?q=80&w=800&auto=format&fit=crop',
                'published_at' => '2026-08-05 14:00:00',
            ],
            [
                'category' => 'proyectos',
                'title' => 'Alianza con empresas para becas de estudio',
                'excerpt' => 'Nuevas alianzas permitirán otorgar 100 becas a estudiantes de excelencia.',
                'content' => '<p>Gracias a nuevas alianzas con el sector privado, la fundación otorgará 100 becas de estudio a estudiantes de excelencia académica de comunidades vulnerables.</p><p>Estas becas cubren matrícula, transporte y materiales educativos durante todo el año escolar.</p>',
                'cover_image' => 'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?q=80&w=800&auto=format&fit=crop',
                'published_at' => '2026-07-22 11:00:00',
            ],
            [
                'category' => 'nutricion',
                'title' => 'Talleres de nutrición para familias',
                'excerpt' => 'Padres y madres aprenden a preparar comidas nutritivas con productos locales.',
                'content' => '<p>Padres y madres de las comunidades beneficiarias participan en talleres prácticos para preparar comidas nutritivas con productos locales de bajo costo.</p><p>Los talleres incluyen educación en higiene, planificación de menús y lactancia materna.</p>',
                'cover_image' => 'https://images.unsplash.com/photo-1490645935967-10de6ba17061?q=80&w=800&auto=format&fit=crop',
                'published_at' => '2026-07-08 09:30:00',
            ],
            [
                'category' => 'noticias',
                'title' => 'Primera jornada de puertas abiertas en Córdoba',
                'excerpt' => 'La comunidad conoció de cerca los programas y resultados de la fundación.',
                'content' => '<p>La sede de Córdoba abrió sus puertas a la comunidad para compartir los avances de los programas educativos y nutricionales de la fundación.</p><p>La jornada incluyó recorridos por las aulas, muestras de los talleres y espacios de conversación con el equipo.</p>',
                'cover_image' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=800&auto=format&fit=crop',
                'published_at' => '2026-06-25 15:00:00',
            ],
        ];

        foreach ($posts as $data) {
            Post::create([
                'category_id' => $categories[$data['category']],
                'title' => $data['title'],
                'slug' => Post::uniqueSlug($data['title']),
                'excerpt' => $data['excerpt'],
                'content' => $data['content'],
                'cover_image' => $data['cover_image'],
                'is_active' => true,
                'published_at' => $data['published_at'],
            ]);
        }
    }
}
