<div class="brand-loop-section py-5 bg-white border-bottom overflow-hidden">
    <div class="container text-center mb-4">
        <span class="text-uppercase small fw-bold text-muted tracking-widest font-oswald" style="font-size: 13px; letter-spacing: 2px;">Official Brand Partners</span>
    </div>
    
    <div class="brand-slider">
        <div class="brand-track">
         
            <div class="brand-item"><img src="{{ asset('images/brand-barbie.png') }}" alt="Barbie" style="height: 95px; max-width: 220px; object-fit: contain;"></div>
            <div class="brand-item"><img src="{{ asset('images/brand-hotwheels.png') }}" alt="Hot Wheels" style="height: 140px; max-width: 220px; object-fit: contain;"></div>
            <div class="brand-item"><img src="{{ asset('images/brand-lego.png') }}" alt="Lego" style="height: 95px; max-width: 220px; object-fit: contain;"></div>
            <div class="brand-item"><img src="{{ asset('images/brand-toystory.png') }}" alt="Toy Story" style="height: 95px; max-width: 220px; object-fit: contain;"></div>
            <div class="brand-item"><img src="{{ asset('images/logo-tayo.png') }}" alt="Tayo" style="height: 95px; max-width: 220px; object-fit: contain;"></div>
            <div class="brand-item"><img src="{{ asset('images/brand-avengers.png') }}" alt="Avengers" style="height: 95px; max-width: 220px; object-fit: contain;"></div>
            <div class="brand-item"><img src="{{ asset('images/brand-thomas.png') }}" alt="Thomas & Friends" style="height: 135px; max-width: 220px; object-fit: contain;"></div>
            <div class="brand-item"><img src="{{ asset('images/brand-poli.png') }}" alt="Robocar Poli" style="height: 95px; max-width: 220px; object-fit: contain;"></div>
            
            <div class="brand-item"><img src="{{ asset('images/brand-barbie.png') }}" alt="Barbie" style="height: 95px; max-width: 220px; object-fit: contain;"></div>
            <div class="brand-item"><img src="{{ asset('images/brand-hotwheels.png') }}" alt="Hot Wheels" style="height: 140px; max-width: 220px; object-fit: contain;"></div>
            <div class="brand-item"><img src="{{ asset('images/brand-lego.png') }}" alt="Lego" style="height: 95px; max-width: 220px; object-fit: contain;"></div>
            <div class="brand-item"><img src="{{ asset('images/brand-toystory.png') }}" alt="Toy Story" style="height: 95px; max-width: 220px; object-fit: contain;"></div>
            <div class="brand-item"><img src="{{ asset('images/logo-tayo.png') }}" alt="Tayo" style="height: 95px; max-width: 220px; object-fit: contain;"></div>
            <div class="brand-item"><img src="{{ asset('images/brand-avengers.png') }}" alt="Avengers" style="height: 95px; max-width: 220px; object-fit: contain;"></div>
            <div class="brand-item"><img src="{{ asset('images/brand-thomas.png') }}" alt="Thomas & Friends" style="height: 135px; max-width: 220px; object-fit: contain;"></div>
            <div class="brand-item"><img src="{{ asset('images/brand-poli.png') }}" alt="Robocar Poli" style="height: 95px; max-width: 220px; object-fit: contain;"></div>
        </div>
    </div>
</div>

<style>
.brand-slider {
    display: flex;
    width: 100%;
    overflow: hidden;
    white-space: nowrap;
    position: relative;
}

.brand-slider::before,
.brand-slider::after {
    content: "";
    position: absolute;
    top: 0;
    width: 80px;
    height: 100%;
    z-index: 2;
    pointer-events: none;
}

.brand-slider::before {
    left: 0;
    background: linear-gradient(to right, #ffffff, rgba(255, 255, 255, 0));
}

.brand-slider::after {
    right: 0;
    background: linear-gradient(to left, #ffffff, rgba(255, 255, 255, 0));
}

.brand-track {
    display: flex;
    width: max-content;
    animation: scrollBrands 32s linear infinite;
    align-items: center;
}

.brand-track:hover {
    animation-play-state: paused;
}

.brand-item {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 32px;
    opacity: 1;
}

@keyframes scrollBrands {
    0% {
        transform: translateX(0);
    }
    100% {
        transform: translateX(-50%);
    }
}
</style>