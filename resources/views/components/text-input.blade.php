@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-white/10 bg-white/5 text-white placeholder-gray-400 focus:border-indigo-500 focus:ring-blue-500 rounded-md shadow-sm']) }}>
