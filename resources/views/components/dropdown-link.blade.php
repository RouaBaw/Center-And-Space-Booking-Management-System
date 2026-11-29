<a
    {{ $attributes->merge([
        'class' => '
            block
            w-full
            px-4
            py-2.5
            text-start
            text-sm
            font-medium
            text-gray-600
            hover:bg-[#F0FAFA]
            hover:text-[#0A8F94]
            focus:outline-none
            focus:bg-[#F0FAFA]
            focus:text-[#0A8F94]
            transition
        '
    ]) }}
>
    {{ $slot }}
</a>
