<?php

namespace App;

class Seo
{
    const SEO_GLOBAL = [
        //Español
        'Inicio'=>[
            'index'=>[
                'title' => 'Alicorp | Perú | Inicio',
                'desc' => '',
                'image' => ''
            ],
            'clausula'=>[
                'title' => 'Alicorp | Perú | Claúsula informativa de videovigilancia',
                'desc' => '',
                'image' => ''
            ],
            'clientesProveedores'=>[
                'title' => 'Alicorp | Perú | Clientes y proveedores',
                'desc' => '',
                'image' => ''
            ],
            'consentimientoCookies'=>[
                'title' => 'Alicorp | Perú | Consentimiento de cookies',
                'desc' => '',
                'image' => ''
            ],
            'consentimientoUsoAdicional'=>[
                'title' => 'Alicorp | Perú | Consentimiento de uso adicional',
                'desc' => '',
                'image' => ''
            ],
            'politicasPrivacidad'=>[
                'title' => 'Alicorp | Perú | Políticas de privacidad',
                'desc' => '',
                'image' => ''
            ],
            'nosotros'=>[
                'title' => 'Alicorp | Perú | Nosotros',
                'desc' => '',
                'image' => ''
            ],
            'consumoMasivo'=>[
                'title' => 'Alicorp | Perú | Consumo Masivo',
                'desc' => '',
                'image' => ''
            ],
            'alicorp'=>[
                'title' => 'Alicorp | Perú | Alicorp B2B',
                'desc' => '',
                'image' => ''
            ],
            'acuicultura'=>[
                'title' => 'Alicorp | Perú | Acuicultura',
                'desc' => '',
                'image' => ''
            ],
            'sostenibilidad'=>[
                'title' => 'Alicorp | Perú | Sostenibilidad',
                'desc' => '',
                'image' => ''
            ],
            'sostenibilidadReportes'=>[
                'title' => 'Reportes de Sostenibilidad | Alicorp',
                'desc' => '',
                'image' => ''
            ],
            'terminosCondiciones'=>[
                'title' => 'Alicorp | Perú | Términos y condiciones',
                'desc' => '',
                'image' => ''
            ],
            'declaracionBeneficiario'=>[
                'title' => 'Alicorp | Perú | Declaración de beneficiario final',
                'desc' => '',
                'image' => ''
            ],
            'indexbol'=>[
                'title' => 'Alicorp | Bolivia | Inicio',
                'desc' => '',
                'image' => ''
            ],
            'indexecu'=>[
                'title' => 'Alicorp | Ecuador | Inicio',
                'desc' => '',
                'image' => ''
            ],
            'nosotrosecu'=>[
                'title' => 'Alicorp | Ecuador | Nosotros',
                'desc' => '',
                'image' => ''
            ],
            'consumoMasivoEcu'=>[
                'title' => 'Alicorp | Ecuador | Consumo Masivo',
                'desc' => '',
                'image' => ''
            ],
            'acuiculturaEcu'=>[
                'title' => 'Alicorp | Ecuador | Acuicultura',
                'desc' => '',
                'image' => ''
            ],
            'alicorpEcu'=>[
                'title' => 'Alicorp | Ecuador | Alicorp B2B',
                'desc' => '',
                'image' => ''
            ],
            'nosotrosbol'=>[
                'title' => 'Alicorp | Bolivia | Nosotros',
                'desc' => '',
                'image' => ''
            ],
            'consumoMasivoBo'=>[
                'title' => 'Alicorp | Bolivia | Consumo Masivo',
                'desc' => '',
                'image' => ''
            ],
            'alicorpBo'=>[
                'title' => 'Alicorp | Bolivia | Alicorp B2B',
                'desc' => '',
                'image' => ''
            ],
            'clientesProveedoresBo'=>[
                'title' => 'Alicorp | Bolivia | Clientes y proveedores',
                'desc' => '',
                'image' => ''
            ],
            'clientesProveedoresEcu'=>[
                'title' => 'Alicorp | Ecuador | Clientes y proveedores',
                'desc' => '',
                'image' => ''
            ],
            'espinoconsumoMasivo'=>[
                'title' => 'Alicorp | Perú | Industrias del Espino | Consumo masivo',
                'desc' => 'Acompañamos a millones de hogares a través de nuestro portafolio de productos de alimentos, cuidado del hogar y cuidado personal.',
                'image' => ''
            ],
            'alicorpb2b'=>[
                'title' => 'https://www.alicorp.com.pe/images/share.png',
                'desc' => '',
                'image' => ''
            ],
            'sostenibilidadBol'=>[
                'title' => 'Alicorp | Bolivia | Sostenibilidad',
                'desc' => '',
                'image' => ''
            ],
            'sostenibilidadEcu'=>[
                'title' => 'Alicorp | Ecuador | Sostenibilidad',
                'desc' => '',
                'image' => ''
            ],
            'alicorpb2b'=>[
                'title' => 'Alicorp | Perú | B2B',
                'desc' => 'Nuestra unidad de negocios B2B se enfoca en brindar insumos para los sectores de gastronomía y panificación.',
                'image' => ''
            ],
        ],
        'Contacto'=>[
            'index'=>[
                'title' => 'Alicorp | Perú | Contacto',
                'desc' => '',
                'image' => ''
            ],
            'formulario'=>[
                'title' => 'Alicorp | Perú | Formulario de contacto',
                'desc' => '',
                'image' => ''
            ],
            'preguntasfrecuentes'=>[
                'title' => 'Alicorp | Perú | Preguntas Frecuentes',
                'desc' => '',
                'image' => ''
            ],
            'oportunidades'=>[
                'title' => 'Alicorp | Perú | Preguntas Frecuentes - Oportunidades',
                'desc' => '',
                'image' => ''
            ],
            'clientes'=>[
                'title' => 'Alicorp | Perú | Preguntas Frecuentes - Clientes',
                'desc' => '',
                'image' => ''
            ],
            'proveedores'=>[
                'title' => 'Alicorp | Perú | Preguntas Frecuentes - Proveedores',
                'desc' => '',
                'image' => ''
            ],
            'inversionistas'=>[
                'title' => 'Alicorp | Perú | Preguntas Frecuentes - Inversionistas',
                'desc' => '',
                'image' => ''
            ],
            'ubicaciones'=>[
                'title' => 'Alicorp | Perú | Ubicaciones',
                'desc' => '',
                'image' => ''
            ],
            'ubicacionesBo'=>[
                'title' => 'Alicorp | Bolivia | Ubicaciones',
                'desc' => '',
                'image' => ''
            ],
            'ubicacionesEcu'=>[
                'title' => 'Alicorp | Ecuador | Ubicaciones',
                'desc' => '',
                'image' => ''
            ],
            'contactoEcu'=>[
                'title' => 'Alicorp | Ecuador | Contacto',
                'desc' => '',
                'image' => ''
            ],
            'formularioEcu'=>[
                'title' => 'Alicorp | Ecuador | Formulario de contacto',
                'desc' => '',
                'image' => ''
            ],
            'preguntasfrecuentesEcu'=>[
                'title' => 'Alicorp | Ecuador | Preguntas Frecuentes',
                'desc' => '',
                'image' => ''
            ],
            'oportunidadesecu'=>[
                'title' => 'Alicorp | Ecuador | Preguntas Frecuentes - Oportunidades',
                'desc' => '',
                'image' => ''
            ],
            'clientesecu'=>[
                'title' => 'Alicorp | Ecuador | Preguntas Frecuentes - Clientes',
                'desc' => '',
                'image' => ''
            ],
            'proveedoresecu'=>[
                'title' => 'Alicorp | Ecuador | Preguntas Frecuentes - Proveedores',
                'desc' => '',
                'image' => ''
            ],
            'inversionistasecu'=>[
                'title' => 'Alicorp | Ecuador | Preguntas Frecuentes - Inversionistas',
                'desc' => '',
                'image' => ''
            ],
            'contactoBo'=>[
                'title' => 'Alicorp | Bolivia | Contacto',
                'desc' => '',
                'image' => ''
            ],
            'formularioBo'=>[
                'title' => 'Alicorp | Bolivia | Formulario de contacto',
                'desc' => '',
                'image' => ''
            ],
            'preguntasfrecuentesBo'=>[
                'title' => 'Alicorp | Bolivia | Preguntas Frecuentes',
                'desc' => '',
                'image' => ''
            ],
            'oportunidadesbol'=>[
                'title' => 'Alicorp | Bolivia | Preguntas Frecuentes - Oportunidades',
                'desc' => '',
                'image' => ''
            ],
            'clientesbol'=>[
                'title' => 'Alicorp | Bolivia | Preguntas Frecuentes - Clientes',
                'desc' => '',
                'image' => ''
            ],
            'proveedoresbol'=>[
                'title' => 'Alicorp | Bolivia | Preguntas Frecuentes - Proveedores',
                'desc' => '',
                'image' => ''
            ],
            'inversionistasbol'=>[
                'title' => 'Alicorp | Bolivia | Preguntas Frecuentes - Inversionistas',
                'desc' => '',
                'image' => ''
            ],
        ],
        'Inversionista'=>[
            'index'=>[
                'title' => 'Alicorp | Perú | Inversionistas',
                'desc' => '',
                'image' => ''
            ],
            'acciones'=>[
                'title' => 'Alicorp | Perú | Inversionistas - Información de la Acción',
                'desc' => '',
                'image' => ''
            ],
            'analistas'=>[
                'title' => 'Alicorp | Perú | Inversionistas - Analistas',
                'desc' => '',
                'image' => ''
            ],
            'comites'=>[
                'title' => 'Alicorp | Perú | Inversionistas - Comités',
                'desc' => '',
                'image' => ''
            ],
            'directorio'=>[
                'title' => 'Alicorp | Perú | Inversionistas - Directorio',
                'desc' => '',
                'image' => ''
            ],
            'documentacion'=>[
                'title' => 'Alicorp | Perú | Inversionistas - Documentación',
                'desc' => '',
                'image' => ''
            ],
            'politicas'=>[
                'title' => 'Alicorp | Perú | Inversionistas - Documentación Políticas',
                'desc' => '',
                'image' => ''
            ],
            'procedimientos'=>[
                'title' => 'Alicorp | Perú | Inversionistas - Documentación Procedimientos',
                'desc' => '',
                'image' => ''
            ],
            'reglamentos'=>[
                'title' => 'Alicorp | Perú | Inversionistas - Documentación Reglamentos',
                'desc' => '',
                'image' => ''
            ],
            'otros'=>[
                'title' => 'Alicorp | Perú | Inversionistas - Documentación Otros',
                'desc' => '',
                'image' => ''
            ],
            'ejecutivos'=>[
                'title' => 'Alicorp | Perú | Inversionistas - Ejecutivos',
                'desc' => '',
                'image' => ''
            ],
            'gobierno'=>[
                'title' => 'Alicorp | Perú | Inversionistas - Gobierno Corporativo',
                'desc' => '',
                'image' => ''
            ],
            'informacion'=>[
                'title' => 'Alicorp | Perú | Inversionistas - Información Financiera',
                'desc' => '',
                'image' => ''
            ],
            'junta'=>[
                'title' => 'Alicorp | Perú | Inversionistas - Junta de Accionistas',
                'desc' => '',
                'image' => ''
            ],
            'memorias'=>[
                'title' => 'Alicorp | Perú | Inversionistas - Memorias Anuales',
                'desc' => '',
                'image' => ''
            ],
            'memorianual'=>[
                'title' => 'Alicorp | Perú | Reporte Integrado Alicorp 2023',
                'desc' => '',
                'image' => ''
            ],
            'memorianual2022'=>[
                'title' => 'Alicorp | Perú | Memoria Anual 2022',
                'desc' => '',
                'image' => ''
            ],
            'anualmemory'=>[
                'title' => 'Alicorp | Perú | Integrated Report 2023',
                'desc' => '',
                'image' => ''
            ],
            'preguntas'=>[
                'title' => 'Alicorp | Perú | Inversionistas - Preguntas frecuentes',
                'desc' => '',
                'image' => ''
            ],
            'presentaciones'=>[
                'title' => 'Alicorp | Perú | Inversionistas - Presentaciones',
                'desc' => '',
                'image' => ''
            ],
            'hechosimportantes'=>[
                'title' => 'Alicorp | Perú | Hechos de Importancia',
                'desc' => '',
                'image' => ''
            ],
        ],
        'Noticias'=>[
            'index'=>[
                'title' => '',
                'desc' => 'Últimas noticias y novedades de Alicorp.',
                'image' => ''
            ],
            'detalle'=>[
                'title' => '',
                'desc' => '',
                'image' => ''
            ],
        ],
        'Promociones'=>[
            'index'=>[
                'title' => 'Alicorp | Perú | Promociones',
                'desc' => 'Ofertas y promociones exclusivas de Alicorp.',
                'image' => ''
            ],
            'detalle'=>[
                'title' => '',
                'desc' => '',
                'image' => ''
            ],
        ],
        // Ingles
        'Home' => [
            'index'=>[
                'title' => 'Alicorp | pais | Home',
                'desc' => '',
                'image' => ''
            ],
            'clause'=>[
                'title' => 'Alicorp | pais | Video surveillance information clause',
                'desc' => '',
                'image' => ''
            ],
            'suppliers'=>[
                'title' => 'Alicorp | pais | Clients and suppliers',
                'desc' => '',
                'image' => ''
            ],
            'consent'=>[
                'title' => 'Alicorp | pais | Cookie consent',
                'desc' => '',
                'image' => ''
            ],
            'useconsent'=>[
                'title' => 'Alicorp | pais | Additional use consent',
                'desc' => '',
                'image' => ''
            ],
            'statement'=>[
                'title' => 'Alicorp | pais | Final Beneficiary Statement',
                'desc' => '',
                'image' => ''
            ],
            'about'=>[
                'title' => 'Alicorp | pais | About Us',
                'desc' => '',
                'image' => ''
            ],
            'sustainability'=>[
                'title' => 'Alicorp | pais | Sustainability',
                'desc' => '',
                'image' => ''
            ],
            'conditions'=>[
                'title' => 'Alicorp | pais | Terms and Conditions',
                'desc' => '',
                'image' => ''
            ],
            'policies'=>[
                'title' => 'Alicorp | pais | Privacy policies',
                'desc' => '',
                'image' => ''
            ],
            'aquaculture'=>[
                'title' => 'Alicorp | pais | Aquaculture',
                'desc' => '',
                'image' => ''
            ],
            'alicorpb2b'=>[
                'title' => 'Alicorp | pais | Alicorp B2B',
                'desc' => '',
                'image' => ''
            ],
            'consumergoods'=>[
                'title' => 'Alicorp | pais | Consumer Goods',
                'desc' => '',
                'image' => ''
            ],
            'espinob2b'=>[
                'title' => 'Alicorp | pais | Industrias del Espino B2B',
                'desc' => '',
                'image' => ''
            ],
            'espinogoods'=>[
                'title' => 'Alicorp | pais | Industrias del Espino Consumer Goods',
                'desc' => '',
                'image' => ''
            ],
            'indexbolen'=>[
                'title' => 'Alicorp | pais | Home',
                'desc' => '',
                'image' => ''
            ],
            'indexecuen'=>[
                'title' => 'Alicorp | pais | Home',
                'desc' => '',
                'image' => ''
            ],
            'sustainabilitybol'=>[
                'title' => 'Alicorp | Bolivia | Sustainability',
                'desc' => '',
                'image' => ''
            ],
            'sustainabilityecu'=>[
                'title' => 'Alicorp | Ecuador | Sustainability',
                'desc' => '',
                'image' => ''
            ],
            'consumergoodsecu'=>[
                'title' => 'Alicorp | Ecuador | Consumer goods',
                'desc' => '',
                'image' => ''
            ],
            'alicorpb2bbol'=>[
                'title' => 'Alicorp | Bolivia | B2B',
                'desc' => 'Our B2B business unit focuses on providing supplies for the gastronomy, baking, cleaning and industrial clients sectors.',
                'image' => ''
            ],
            'aquacultureecu'=>[
                'title' => 'Alicorp | Ecuador | Aquaculture',
                'desc' => 'Guided by the purpose of transforming aquaculture to nourish tomorrow, our aquaculture business focuses on providing the best comprehensive',
                'image' => ''
            ],
            'suppliersecu'=>[
                'title' => 'Alicorp | Ecuador | Suppliers and clients',
                'desc' => 'Access to suppliers of Ecuador',
                'image' => ''
            ],
            'aboutecu'=>[
                'title' => 'Alicorp | Ecuador | We are Alicorp',
                'desc' => 'We started as an oil and soap company; We expanded into food, home and personal care.',
                'image' => ''
            ],
            'aboutbol'=>[
                'title' => 'Alicorp | Bolivia | We are Alicorp',
                'desc' => 'We started as an oil and soap company; We expanded into food, home and personal care. ',
                'image' => ''
            ],
            'suppliersbol'=>[
                'title' => 'Alicorp | Bolivia | Suppliers and clients',
                'desc' => 'Access to suppliers of Bolivia',
                'image' => ''
            ],
            'consumergoodsbol'=>[
                'title' => 'Alicorp | Bolivia | Consumer goods',
                'desc' => 'We serve millions of homes through our portfolio of food, home care and personal care products.',
                'image' => ''
            ],

        ],
        'Investors' => [
            'index'=>[
                'title' => 'Alicorp | pais | Investors',
                'desc' => '',
                'image' => ''
            ],
            'analysts'=>[
                'title' => 'Alicorp | Peru | Investors - Analysts Coverage',
                'desc' => '',
                'image' => ''
            ],
            'committees'=>[
                'title' => 'Alicorp | Peru | Investors - Board Committees',
                'desc' => '',
                'image' => ''
            ],
            'boardofdirectors'=>[
                'title' => 'Alicorp | Peru | Investors - Board of Directors',
                'desc' => '',
                'image' => ''
            ],
            'documents'=>[
                'title' => 'Alicorp | Peru | Investors - Documents',
                'desc' => '',
                'image' => ''
            ],
            'documentsother'=>[
                'title' => 'Alicorp | Peru | Investors - Other Documents',
                'desc' => '',
                'image' => ''
            ],
            'documentspolicies'=>[
                'title' => 'Alicorp | Peru | Investors - Policies',
                'desc' => '',
                'image' => ''
            ],
            'documentsprocedures'=>[
                'title' => 'Alicorp | Peru | Investors - Procedures',
                'desc' => '',
                'image' => ''
            ],
            'documentsregulations'=>[
                'title' => 'Alicorp | Peru | Investors - Regulations',
                'desc' => '',
                'image' => ''
            ],
            'executives'=>[
                'title' => 'Alicorp | Peru | Investors - Executives',
                'desc' => '',
                'image' => ''
            ],
            'corporategovernance'=>[
                'title' => 'Alicorp | Peru | Investors - Corporate Governance',
                'desc' => '',
                'image' => ''
            ],
            'stockinformation'=>[
                'title' => 'Alicorp | Peru | Investors - Stock information',
                'desc' => '',
                'image' => ''
            ],
            'shareholdersmeetings'=>[
                'title' => 'Alicorp | Peru | Investors - Shareholders Meetings',
                'desc' => '',
                'image' => ''
            ],
            'annualreport'=>[
                'title' => 'Alicorp | Peru | Investors - Annual Report',
                'desc' => '',
                'image' => ''
            ],
            'frequentquestions'=>[
                'title' => 'Alicorp | Peru | Investors - Frequent Questions',
                'desc' => '',
                'image' => ''
            ],
            'presentations'=>[
                'title' => 'Alicorp | Peru | Investors - Presentations',
                'desc' => '',
                'image' => ''
            ],
            'integratedreport2023'=>[
                'title' => 'Alicorp | Peru | Integrated Report 2023',
                'desc' => '',
                'image' => ''
            ],
            'significantevents'=>[
                'title' => 'Alicorp | Perú | Significant Events',
                'desc' => '',
                'image' => ''
            ],

        ],
        'Contact' => [
            'index'=>[
                'title' => "Alicorp | pais | Contact Us",
                'desc' => '',
                'image' => ''
            ],
            'Contactform'=>[
                'title' => 'Alicorp | pais | Contact form',
                'desc' => '',
                'image' => ''
            ],
            'frequentquestions'=>[
                'title' => 'Alicorp | pais | Frequent questions',
                'desc' => '',
                'image' => ''
            ],
            'clients'=>[
                'title' => 'Alicorp | pais | Frequent questions - Clients',
                'desc' => '',
                'image' => ''
            ],
            'investors'=>[
                'title' => 'Alicorp | pais | Frequent questions - Investors',
                'desc' => '',
                'image' => ''
            ],
            'opportunities'=>[
                'title' => 'Alicorp | pais | Frequent questions - Opportunities',
                'desc' => '',
                'image' => ''
            ],
            'suppliers'=>[
                'title' => 'Alicorp | pais | Frequent questions - Suppliers',
                'desc' => '',
                'image' => ''
            ],
            'locations'=>[
                'title' => 'Alicorp | pais | Locations',
                'desc' => '',
                'image' => ''
            ],
            'locationsecu'=>[
                'title' => 'Alicorp | Ecuador | Locations',
                'desc' => 'Where are we?',
                'image' => ''
            ],
            'locationsbol'=>[
                'title' => 'Alicorp | Bolivia | Locations',
                'desc' => 'Where are we?',
                'image' => ''
            ],

        ],
        'News' => [
            'index'=>[
                'title' => 'Alicorp | pais | News',
                'desc' => 'Latest news and developments from Alicorp.',
                'image' => ''
            ],
            'detalle'=>[
                'title' => '',
                'desc' => '',
                'image' => ''
            ],

        ],
        'Promotions'=>[
            'index'=>[
                'title' => 'Alicorp | Perú | Promotions',
                'desc' => 'Exclusive offers and promotions from Alicorp.',
                'image' => ''
            ],
            'detalle'=>[
                'title' => '',
                'desc' => '',
                'image' => ''
            ],
        ],

    ];

}