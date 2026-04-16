<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class EbookController extends Controller
{
    /**
     * Muestra la página "Mi Ebook" con información del ebook y botón de descarga.
     */
    public function index()
    {
        $user = Auth::user();

        return view('ebooks.mi-ebook', [
            'user' => $user,
            'ebook' => [
                'title'       => 'Guía Completa de Marketing Digital',
                'description' => 'Descubre las estrategias más efectivas para hacer crecer tu negocio en el mundo digital. Esta guía cubre SEO, redes sociales, email marketing, publicidad pagada y mucho más.',
                'author'      => 'Gigitals',
                'pages'       => 45,
                'version'     => '2.0',
                'updated_at'  => '2026-04-01',
            ],
        ]);
    }

    /**
     * Genera y descarga el PDF personalizado con watermark del usuario.
     * El PDF se genera al momento (no se almacena en disco).
     */
    public function download()
    {
        $user = Auth::user();

        $data = [
            'user'  => $user,
            'email' => $user->email,
            'chapters' => $this->getEbookContent(),
        ];

        $pdf = Pdf::loadView('ebooks.pdf-content', $data);

        // Configuración del PDF
        $pdf->setPaper('A4', 'portrait');
        $pdf->setOption('isHtml5ParserEnabled', true);
        $pdf->setOption('isRemoteEnabled', false);
        $pdf->setOption('defaultFont', 'DejaVu Sans');

        $filename = 'ebook-personalizado-' . str_replace(['@', '.'], ['-', '-'], $user->email) . '.pdf';

        // Stream directo, nunca se guarda en disco
        return $pdf->stream($filename);
    }

    /**
     * Contenido de ejemplo del ebook (en producción vendría de la BD).
     */
    private function getEbookContent(): array
    {
        return [
            [
                'title' => 'Capítulo 1: Introducción al Marketing Digital',
                'content' => '
                    <p>El marketing digital es el conjunto de estrategias y técnicas que se emplean en medios y canales de internet para promocionar productos, servicios o marcas. A diferencia del marketing tradicional, el marketing digital permite una segmentación más precisa, resultados medibles en tiempo real y una interacción directa con el público objetivo.</p>
                    <p>En la era actual, donde más del 60% de la población mundial tiene acceso a internet, dominar las herramientas y estrategias del marketing digital no es una opción, sino una necesidad para cualquier negocio que quiera crecer y mantenerse competitivo.</p>
                    <h3>¿Por qué es importante el Marketing Digital?</h3>
                    <ul>
                        <li><strong>Alcance global:</strong> Puedes llegar a clientes en cualquier parte del mundo.</li>
                        <li><strong>Costo-efectividad:</strong> Las campañas digitales son más económicas que las tradicionales.</li>
                        <li><strong>Medición precisa:</strong> Cada acción puede ser medida y optimizada.</li>
                        <li><strong>Segmentación avanzada:</strong> Llegas exactamente a tu público ideal.</li>
                        <li><strong>Interacción directa:</strong> Comunicación bidireccional con tus clientes.</li>
                    </ul>
                ',
            ],
            [
                'title' => 'Capítulo 2: SEO — Posicionamiento en Buscadores',
                'content' => '
                    <p>El SEO (Search Engine Optimization) es el proceso de optimizar tu sitio web para que aparezca en las primeras posiciones de los resultados orgánicos de los motores de búsqueda como Google, Bing o Yahoo.</p>
                    <h3>Pilares del SEO</h3>
                    <p><strong>1. SEO On-Page:</strong> Se refiere a todas las optimizaciones que puedes hacer dentro de tu propio sitio web. Esto incluye la optimización de títulos, meta descripciones, encabezados (H1, H2, H3), URLs amigables, contenido de calidad, uso correcto de palabras clave, imágenes optimizadas y velocidad de carga.</p>
                    <p><strong>2. SEO Off-Page:</strong> Involucra todas las acciones fuera de tu sitio web que afectan tu posicionamiento. El factor más importante es el link building (obtener enlaces de calidad desde otros sitios web), pero también incluye menciones de marca, señales sociales y la autoridad de tu dominio.</p>
                    <p><strong>3. SEO Técnico:</strong> Se enfoca en la infraestructura de tu sitio web: indexación, rastreo, arquitectura del sitio, sitemap XML, robots.txt, HTTPS, datos estructurados (Schema.org) y Core Web Vitals.</p>
                    <h3>Herramientas esenciales</h3>
                    <ul>
                        <li>Google Search Console</li>
                        <li>Google Analytics 4</li>
                        <li>Ahrefs / SEMrush</li>
                        <li>Screaming Frog</li>
                    </ul>
                ',
            ],
            [
                'title' => 'Capítulo 3: Email Marketing',
                'content' => '
                    <p>El email marketing sigue siendo una de las estrategias más rentables del marketing digital, con un ROI promedio de $42 por cada $1 invertido. Consiste en el envío de correos electrónicos a una base de datos de suscriptores con el objetivo de informar, educar, vender o fidelizar.</p>
                    <h3>Tipos de campañas de email</h3>
                    <p><strong>Newsletter:</strong> Boletines informativos periódicos con contenido de valor, noticias del sector y actualizaciones de la marca. Son ideales para mantener el engagement con tu audiencia.</p>
                    <p><strong>Campañas promocionales:</strong> Emails diseñados para promocionar productos, servicios u ofertas especiales. Tienen un objetivo claro de conversión.</p>
                    <p><strong>Secuencias de automatización:</strong> Series de emails que se envían automáticamente basándose en el comportamiento del usuario: bienvenida, carrito abandonado, post-compra, re-engagement, etc.</p>
                    <h3>Buenas prácticas</h3>
                    <ul>
                        <li>Segmenta tu lista de suscriptores</li>
                        <li>Personaliza el asunto y el contenido</li>
                        <li>Optimiza para dispositivos móviles</li>
                        <li>Haz pruebas A/B constantemente</li>
                        <li>Mantén limpia tu base de datos</li>
                    </ul>
                ',
            ],
            [
                'title' => 'Capítulo 4: Redes Sociales',
                'content' => '
                    <p>Las redes sociales son plataformas fundamentales para cualquier estrategia de marketing digital. Permiten construir comunidad, generar engagement, aumentar la visibilidad de marca y dirigir tráfico hacia tu sitio web o tienda online.</p>
                    <h3>Estrategias por plataforma</h3>
                    <p><strong>Instagram:</strong> Ideal para contenido visual. Utiliza Reels para alcance orgánico, Stories para engagement diario, y publica contenido de valor en el feed. Los carruseles educativos tienen alta tasa de guardado y compartido.</p>
                    <p><strong>LinkedIn:</strong> La red profesional por excelencia. Comparte contenido de liderazgo de pensamiento, casos de estudio y artículos técnicos. Ideal para B2B y marca personal profesional.</p>
                    <p><strong>TikTok:</strong> Contenido corto, auténtico y entretenido. El algoritmo favorece la viralidad y permite llegar a audiencias masivas sin necesidad de una gran base de seguidores.</p>
                    <p><strong>YouTube:</strong> El segundo buscador más grande del mundo. Contenido educativo, tutoriales, reviews y vlogs tienen un gran potencial de posicionamiento a largo plazo.</p>
                ',
            ],
            [
                'title' => 'Capítulo 5: Publicidad Digital (SEM/PPC)',
                'content' => '
                    <p>La publicidad digital es un componente esencial de cualquier estrategia de marketing online. Permite obtener resultados inmediatos y escalar rápidamente, complementando las estrategias orgánicas como SEO y redes sociales.</p>
                    <h3>Google Ads</h3>
                    <p>Google Ads es la plataforma de publicidad de pago por clic más popular. Permite crear anuncios que aparecen en los resultados de búsqueda de Google, en YouTube, en Gmail y en millones de sitios web asociados a la Red de Display de Google.</p>
                    <h3>Meta Ads (Facebook e Instagram)</h3>
                    <p>Meta Ads ofrece una segmentación increíblemente detallada basada en intereses, comportamientos, datos demográficos y audiencias similares (lookalike). Es ideal para campañas de reconocimiento de marca, generación de leads y ventas directas.</p>
                    <h3>Métricas clave</h3>
                    <ul>
                        <li><strong>CPC:</strong> Costo por clic</li>
                        <li><strong>CPM:</strong> Costo por mil impresiones</li>
                        <li><strong>CTR:</strong> Tasa de clics</li>
                        <li><strong>ROAS:</strong> Retorno sobre la inversión publicitaria</li>
                        <li><strong>CPA:</strong> Costo por adquisición</li>
                    </ul>
                ',
            ],
        ];
    }
}
