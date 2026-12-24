{{-- The first letters of a $name, for a person with no picture. Decoration: the name is beside it. --}}
<span class="initials" aria-hidden="true">{{ mb_strtoupper(implode('', array_map(fn (string $word): string => mb_substr($word, 0, 1), array_slice(preg_split('/\s+/u', trim($name)) ?: [], 0, 2)))) }}</span>
