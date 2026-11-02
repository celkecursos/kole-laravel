{{-- Ícone do Lucide pelo nome: <x-kole::icone nome="save" />. Nome não registrado não desenha nada. --}}
@props(['nome' => null, 'girar' => false])
{!! \Celke\Kole\Icones::svg($nome, (string) $attributes->get('class', ''), (bool) $girar) !!}
