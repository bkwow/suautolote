<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        // Datos para la página principal
        $data = [
            'title' => 'AutoFinance Pro - Financiamiento Automotriz',
            'meta_description' => 'Financia tu vehículo nuevo o usado con AutoFinance Pro. Aprobación rápida, tasas competitivas y planes flexibles.',
            'current_section' => 'inicio'
        ];

        return view('public/home', $data);
    }

    public function servicios()
    {
        $data = [
            'title' => 'Servicios - AutoFinance Pro',
            'meta_description' => 'Conoce nuestros servicios de financiamiento automotriz: vehículos nuevos, usados, refinanciamiento y más.',
            'current_section' => 'servicios'
        ];

        return view('public/servicios', $data);
    }

    public function catalogo()
    {
        $data = [
            'title' => 'Catálogo de Vehículos - AutoFinance Pro',
            'meta_description' => 'Explora nuestro catálogo de vehículos nuevos y seminuevos con financiamiento pre-aprobado.',
            'current_section' => 'catalogo'
        ];

        return view('public/catalogo', $data);
    }

    public function calculadora()
    {
        $data = [
            'title' => 'Calculadora de Crédito - AutoFinance Pro',
            'meta_description' => 'Calcula tu mensualidad y compara opciones de financiamiento con nuestra calculadora gratuita.',
            'current_section' => 'calculadora'
        ];

        return view('public/calculadora', $data);
    }

    public function proceso()
    {
        $data = [
            'title' => 'Proceso de Financiamiento - AutoFinance Pro',
            'meta_description' => 'Conoce nuestro proceso simple de 5 pasos para financiar tu vehículo.',
            'current_section' => 'proceso'
        ];

        return view('public/proceso', $data);
    }

    public function testimonios()
    {
        $data = [
            'title' => 'Testimonios - AutoFinance Pro',
            'meta_description' => 'Lee las experiencias de nuestros clientes satisfechos con nuestros servicios de financiamiento.',
            'current_section' => 'testimonios'
        ];

        return view('public/testimonios', $data);
    }

    public function contacto()
    {
        $data = [
            'title' => 'Contacto - AutoFinance Pro',
            'meta_description' => 'Contáctanos para iniciar tu proceso de pre-aprobación de financiamiento automotriz.',
            'current_section' => 'contacto'
        ];

        return view('public/contacto', $data);
    }

    public function preAprobacion()
    {
        $data = [
            'title' => 'Pre-Aprobación - AutoFinance Pro',
            'meta_description' => 'Solicita tu pre-aprobación en línea y recibe respuesta en 24 horas.',
            'current_section' => 'pre-aprobacion'
        ];

        return view('public/pre_aprobacion', $data);
    }
}