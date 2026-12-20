@props(['language', 'color'])


<?php
    $color_options = [
        'red' => 'text-red-500',
        'indigo' => 'text-indigo-300',
        'cyan' => 'text-cyan-300',
        'yellow' => 'text-yellow-300',
        'orange' => 'text-orange-300',
        'sky' => 'text-sky-500'


    ]
?>

<div>
    <span class="flex gap-2 bg-gray-900 py-2 px-3 rounded-3xl {{ $color_options[$color] }} ring-1 ring-inset ring-gray-700">
        {{ $svg }}
        
        {{ $language }}
    </span>
</div>