@extends('layouts.app')
@section('title', 'Contacto y Asesoría Automotriz - MSA Automotriz')
@section('hide_prefooter', true)

@section('styles')
<link rel="stylesheet" href="{{ asset('css/pages.css') }}?v=40">
<link rel="stylesheet" href="{{ asset('css/contacto.css') }}?v=25">
@endsection

@section('content')

<section class="contact-studio">
    {{-- Lado izquierdo oscuro --}}
    <div class="contact-studio__info">
        <span class="contact-studio__eyebrow">Atención al cliente</span>
        <h1 class="contact-studio__title">Hablemos de tu próximo vehículo.</h1>
        <p class="contact-studio__lead">
            Nuestros asesores comerciales y técnicos están disponibles para cotizaciones, pruebas de manejo y citas en taller.
        </p>

        <dl class="contact-studio__details">
            <div>
                <dt>Central y WhatsApp</dt>
                <dd><a href="tel:+51966154210">+51 966 154 210</a></dd>
            </div>
            <div>
                <dt>Correo electrónico</dt>
                <dd><a href="mailto:contacto@msaautomotriz.com">contacto@msaautomotriz.com</a></dd>
            </div>
            <div>
                <dt>Sede principal</dt>
                <dd>Av. Vía de Evitamiento Norte Cdra. 3 S/N, Cajamarca</dd>
            </div>
            <div>
                <dt>Horario de atención</dt>
                <dd>Lun – Vie: 8:00 am – 6:00 pm &middot; Sáb: 8:00 am – 1:00 pm</dd>
            </div>
        </dl>

        <a href="https://wa.me/51966154210?text={{ urlencode('¡Hola! Me comunico desde la web de MSA Automotriz y deseo información.') }}"
           class="contact-studio__wa" target="_blank" rel="noopener">
            Escribir por WhatsApp
        </a>
    </div>

    {{-- Lado derecho formulario limpio --}}
    <div class="contact-studio__form-wrap">
        <h2 class="contacto-form__title">Envíanos un mensaje</h2>
        <p class="contacto-form__sub">Completa el formulario y te responderemos a la brevedad.</p>

        @if(session('success'))
            <div class="alert-box alert-box--success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert-box alert-box--error">
                <ul class="alert-box__list">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="contacto-form" action="{{ route('contacto.store') }}" method="POST">
            @csrf

            <div class="form-row">
                <div class="form-group">
                    <label for="nombre">Nombre completo *</label>
                    <input type="text" id="nombre" name="nombre" placeholder="Tu nombre y apellido" value="{{ old('nombre') }}" required>
                </div>
                <div class="form-group">
                    <label for="telefono">Teléfono / Celular *</label>
                    <input type="tel" id="telefono" name="telefono" placeholder="Ej: 987 654 321" value="{{ old('telefono') }}" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" placeholder="tucorreo@email.com" value="{{ old('email') }}">
                </div>
                <div class="form-group">
                    <label for="marca">Marca o área de interés</label>
                    <select id="marca" name="marca">
                        <option value="">Selecciona una opción</option>
                        @php $selectedMarca = old('marca', request('marca')); @endphp
                        @foreach($navMarcas as $navMarca)
                        <option value="{{ $navMarca->slug }}" {{ $selectedMarca == $navMarca->slug ? 'selected' : '' }}>{{ $navMarca->nombre }}</option>
                        @endforeach
                        <option value="seminuevos" {{ $selectedMarca == 'seminuevos' ? 'selected' : '' }}>Seminuevos</option>
                        <option value="taller" {{ $selectedMarca == 'taller' ? 'selected' : '' }}>Taller y Posventa</option>
                        <option value="otro" {{ $selectedMarca == 'otro' ? 'selected' : '' }}>Otro / Consulta General</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="asunto">Asunto *</label>
                @php
                    $defaultAsunto = request('asunto')
                        ?? (request('sede') ? 'Consulta Sede ' . request('sede') : null)
                        ?? (request('marca') ? trim('Cotización ' . str_replace('-', ' ', request('marca')) . ' ' . request('modelo')) : '');
                @endphp
                <input type="text" id="asunto" name="asunto" placeholder="¿En qué podemos ayudarte?" value="{{ old('asunto', $defaultAsunto) }}" required>
            </div>

            <div class="form-group">
                <label for="mensaje">Mensaje *</label>
                <textarea id="mensaje" name="mensaje" placeholder="Escribe aquí tu consulta detallada..." required>{{ old('mensaje') }}</textarea>
            </div>

            <button type="submit" class="form-submit">Enviar mensaje</button>
        </form>
    </div>
</section>

@endsection
