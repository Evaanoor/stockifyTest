@props(['icon' => null, 'routeName' => null, 'title' => null])
<li>
    <a href="{{ $routeName ? route($routeName) : '#' }}"
        class="flex items-center p-2 text-base text-gray-900 rounded-lg hover:bg-gray-100 group dark:text-gray-200 dark:hover:bg-gray-700 {{ $routeName && request()->routeIs($routeName) ? 'bg-gray-100 dark:bg-gray-700' : '' }}">
        {{ $icon }}
        <span class="ml-3" sidebar-toggle-item> {{ $title }} </span>
    </a>
</li>
<li>
            <a href="{{ route('stock.createOut') }}" class="flex items-center w-full p-2 text-gray-900 transition duration-75 rounded-lg pl-11 group hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700">Catat Barang Keluar</a>
        </li>
    </ul>
</li>
