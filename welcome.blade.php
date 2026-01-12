<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AviGestión | Del Campo a tu Mesa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>[x-cloak] { display: none !important; }</style>
</head>

<body class="antialiased bg-white font-sans" 
      x-data="{ 
        openModal: false, 
        selectedProduct: {},
        showToast: false,
        toastMessage: '',

        notificarCarrito(prod) {
            let carritoLocal = JSON.parse(localStorage.getItem('carrito_avigestion') || '[]');
            let existe = carritoLocal.find(i => i.id === prod.id);
            if(existe) {
                existe.qty = parseInt(existe.qty) + parseInt(prod.qty);
            } else {
                carritoLocal.push(prod);
            }
            localStorage.setItem('carrito_avigestion', JSON.stringify(carritoLocal));
            
            // Ya no dependemos solo del evento, la lógica visual la forzamos en el click
        }
      }">

    {{-- NOTIFICACIÓN FLOTANTE (Toast) --}}
    <div x-show="showToast" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-y-10 scale-90"
         x-transition:enter-end="opacity-100 transform translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-300"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-90"
         class="fixed bottom-10 right-10 z-[100] bg-gray-900 text-white px-8 py-5 rounded-3xl font-black uppercase italic shadow-2xl border-2 border-yellow-400 flex items-center space-x-4"
         x-cloak>
        <span class="bg-yellow-400 text-black w-8 h-8 flex items-center justify-center rounded-full text-lg not-italic font-bold">✓</span>
        <div>
            <p class="text-[10px] text-yellow-400 leading-none mb-1">ÉXITO</p>
            <span x-text="toastMessage" class="text-sm tracking-tighter"></span>
        </div>
    </div>

    <nav class="bg-white border-b-4 border-yellow-400 shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex justify-between items-center">
            <span class="text-3xl font-black text-red-700 italic tracking-tighter">AVI<span class="text-yellow-500">GESTIÓN</span></span>
            <div class="flex items-center space-x-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-sm font-bold text-gray-700 hover:text-red-700 uppercase transition">Panel de Control</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-bold text-gray-700 hover:text-red-700 uppercase transition">Ingresar</a>
                        <a href="{{ route('register') }}" class="ml-4 bg-red-600 text-white px-6 py-2 rounded-full font-bold hover:bg-red-700 shadow-md transition uppercase text-xs">Registrarse</a>
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <header class="relative bg-red-700 py-24 text-center overflow-hidden">
        <h1 class="text-5xl md:text-7xl font-black text-white mb-6 uppercase tracking-tighter">
            Productos Avícolas <br><span class="text-yellow-400 italic">100% Frescos</span>
        </h1>
        <a href="#catalogo" class="bg-yellow-400 text-red-900 px-10 py-4 rounded-2xl font-black hover:bg-white transition-all shadow-xl uppercase text-lg inline-block">Ver Catálogo Hoy</a>
    </header>

    <section id="catalogo" class="py-20 bg-yellow-50">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-4xl font-black text-gray-800 uppercase italic border-l-8 border-red-600 pl-4 mb-12">Nuestro Catálogo</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                @forelse($productos as $producto)
                    <div x-data="{ cantidad: 1 }" class="bg-white rounded-[2.5rem] shadow-xl border border-gray-100 flex flex-col overflow-hidden transition-all hover:shadow-2xl">
                        <div class="h-64 bg-gray-200 flex items-center justify-center relative">
                            @if($producto->imagen)
                                <img src="{{ asset('storage/' . $producto->imagen) }}" class="w-full h-full object-cover">
                            @else
                                <span class="text-6xl italic">🐣</span>
                            @endif
                            <div class="absolute top-4 left-4 {{ $producto->stock > 0 ? 'bg-green-600' : 'bg-gray-800' }} text-white px-4 py-1 rounded-full font-black text-[10px] uppercase italic shadow-lg">
                                {{ $producto->stock > 0 ? 'En Stock: ' . $producto->stock : 'Agotado' }}
                            </div>
                        </div>

                        <div class="p-8 flex-grow flex flex-col justify-between">
                            <div class="text-center">
                                <h3 class="text-2xl font-black text-gray-800 uppercase mb-2">{{ $producto->nombre }}</h3>
                                <p class="text-gray-500 italic text-sm mb-6">{{ $producto->descripcion }}</p>
                            </div>

                            <div class="space-y-4">
                                <div class="flex items-center justify-center bg-gray-50 rounded-2xl p-2 border-2 border-gray-100">
                                    <button @click="if(cantidad > 1) cantidad--" class="px-4 text-red-600 font-black text-2xl hover:scale-125 transition">-</button>
                                    <span class="w-12 text-center font-black text-xl" x-text="cantidad"></span>
                                    <button @click="cantidad++" class="px-4 text-green-600 font-black text-2xl hover:scale-125 transition">+</button>
                                </div>

                                <div class="flex justify-between items-center bg-yellow-50 p-4 rounded-2xl border-2 border-yellow-200">
                                    <span class="text-3xl font-black text-red-700">${{ number_format($producto->precio, 2) }}</span>
                                    
                                    <button @click="selectedProduct = {{ json_encode($producto) }}; openModal = true" 
                                            class="text-xs font-black uppercase text-gray-800 underline hover:text-red-700 transition">
                                        Detalles
                                    </button>
                                </div>

                                {{-- AQUÍ ESTÁ LA SOLUCIÓN: BOTÓN CON ACTIVACIÓN DIRECTA DEL MENSAJE --}}
                                <button @click="
                                        notificarCarrito({ id: {{ $producto->id }}, nombre: '{{ $producto->nombre }}', precio: {{ $producto->precio }}, qty: cantidad });
                                        toastMessage = '¡' + cantidad + ' {{ $producto->nombre }} agregado(s) al carrito!';
                                        showToast = true;
                                        setTimeout(() => showToast = false, 3000);
                                    "
                                    class="w-full bg-red-600 text-white font-black py-4 rounded-2xl hover:bg-black shadow-lg transition-all uppercase text-sm">
                                    🛒 Realizar Pedido
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="col-span-full text-center font-black uppercase text-gray-400">Sin stock disponible</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- MODAL DE DETALLES --}}
    <div x-show="openModal" class="fixed inset-0 z-[100] overflow-y-auto" x-cloak>
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="openModal" x-transition.opacity class="fixed inset-0 bg-gray-900 opacity-75" @click="openModal = false"></div>

            <div x-show="openModal" x-transition.scale 
                 class="inline-block align-bottom bg-white rounded-[3rem] text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border-t-8 border-red-600">
                
                <div class="p-8">
                    <div class="flex justify-between items-start mb-6">
                        <h3 class="text-3xl font-black text-gray-800 uppercase italic tracking-tighter" x-text="selectedProduct.nombre"></h3>
                        <button @click="openModal = false" class="text-gray-400 hover:text-red-600 text-2xl font-black">×</button>
                    </div>

                    <div class="bg-yellow-50 p-6 rounded-3xl border-2 border-yellow-200 mb-6 text-gray-700 italic" x-text="selectedProduct.descripcion"></div>

                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Precio Final</p>
                            <p class="text-4xl font-black text-red-700">$<span x-text="parseFloat(selectedProduct.precio).toFixed(2)"></span></p>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Stock en Granja</p>
                            <p class="text-xl font-black text-gray-800" x-text="selectedProduct.stock + ' unidades'"></p>
                        </div>
                    </div>
                </div>
                <div class="p-4 bg-gray-50 text-center">
                    <button @click="openModal = false" class="text-xs font-black text-gray-400 uppercase hover:text-red-600 transition">Cerrar Ventana</button>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-gray-900 py-12 text-center border-t-8 border-red-700">
        <p class="text-white font-black text-xl italic uppercase tracking-widest">AviGestión <span class="text-yellow-400">2026</span></p>
        <p class="text-gray-500 text-sm mt-2 font-bold italic uppercase tracking-tighter">Tecnologías de la Información | Proyecto UNACH</p>
    </footer>
</body>
</html>