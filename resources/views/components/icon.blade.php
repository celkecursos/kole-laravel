{{-- Lucide icon by name: <x-kole::icon name="save" />. An unregistered name draws nothing. --}}
@props(['name' => null, 'rotate' => false])
{!! \Celke\Kole\Icons::svg($name, (string) $attributes->get('class', ''), (bool) $rotate) !!}
