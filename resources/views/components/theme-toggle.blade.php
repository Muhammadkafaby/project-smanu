@props(['class' => ''])

<button
    x-data="{
        themes: ['light', 'dark', 'ocean', 'sepia'],
        current: localStorage.getItem('theme') || 'light',
        cycle() {
            let currentIndex = this.themes.indexOf(this.current);
            let nextIndex = (currentIndex + 1) % this.themes.length;
            this.current = this.themes[nextIndex];
            
            // Hapus semua class tema sebelumnya sebelum menambahkan yang baru
            document.documentElement.className = '';
            document.documentElement.classList.add(this.current);
            localStorage.setItem('theme', this.current);
        }
    }"
    @click="cycle"
    type="button"
    class="{{ $class }} inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary-500"
>
    <span x-show="current === 'light'" x-cloak>
        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" /></svg>
    </span>
    <span x-show="current === 'dark'" x-cloak>
        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
    </span>
    <span x-show="current === 'ocean'" x-cloak>
        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2h8a2 2 0 002-2v-1a2 2 0 012-2h1.945M7.737 16.513l.01.011M16.25 16.513l.01.011M12 21V10.5M12 21a2.25 2.25 0 002.25-2.25H9.75A2.25 2.25 0 0012 21z"/></svg>
    </span>
    <span x-show="current === 'sepia'" x-cloak>
        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v11.494m-9-5.494h18" /></svg>
    </span>
</button>