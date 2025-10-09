<div id="navigation-dropdown-app">
    <navigation-dropdown-component></navigation-dropdown-component>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('navigation-dropdown-app')) {
        new Vue({
            el: '#navigation-dropdown-app',
            components: {
                'navigation-dropdown-component': {
                    template: `
                        <nav class="navbar-dropdown">
                            <div class="navbar-brand">
                                <a href="{{ route('home') }}" class="brand-link">
                                    <i class="fas fa-graduation-cap"></i>
                                    <span>EduPlatform</span>
                                </a>
                            </div>
                            
                            <div class="navbar-toggle" @click="toggleMobileMenu">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                            
                            <div class="navbar-menu" :class="{ 'active': mobileMenuOpen }">
                                <div class="navbar-start">
                                    <a href="{{ route('home') }}" 
                                       class="navbar-item" 
                                       :class="{ 'active': isActive('home') }">
                                        <i class="fas fa-home"></i>
                                        Inicio
                                    </a>
                                    
                                    @auth
                                    <a href="{{ route('cursos.index') }}" 
                                       class="navbar-item" 
                                       :class="{ 'active': isActive('cursos.*') }">
                                        <i class="fas fa-book"></i>
                                        Cursos
                                    </a>
                                    @endauth
                                    
                                    <a href="{{ route('nosotros') }}" 
                                       class="navbar-item" 
                                       :class="{ 'active': isActive('nosotros') }">
                                        <i class="fas fa-info-circle"></i>
                                        Nosotros
                                    </a>
                                    
                                    <a href="{{ route('contactanos.index') }}" 
                                       class="navbar-item" 
                                       :class="{ 'active': isActive('contactanos.*') }">
                                        <i class="fas fa-envelope"></i>
                                        Contacto
                                    </a>
                                </div>
                                
                                <div class="navbar-end">
                                    @auth
                                    <div class="navbar-dropdown" :class="{ 'is-active': userDropdownOpen }">
                                        <div class="dropdown-trigger" @click="toggleUserDropdown">
                                            <div class="user-info">
                                                <div class="user-avatar">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                                <span class="user-name">{{ userName }}</span>
                                                <i class="fas fa-chevron-down dropdown-arrow"></i>
                                            </div>
                                        </div>
                                        
                                        <div class="dropdown-menu">
                                            <div class="dropdown-content">
                                                <a href="{{ route('dashboard') }}" class="dropdown-item">
                                                    <i class="fas fa-tachometer-alt"></i>
                                                    Dashboard
                                                </a>
                                                <a href="#" class="dropdown-item">
                                                    <i class="fas fa-user-cog"></i>
                                                    Perfil
                                                </a>
                                                <a href="#" class="dropdown-item">
                                                    <i class="fas fa-cog"></i>
                                                    Configuración
                                                </a>
                                                <hr class="dropdown-divider">
                                                <form action="{{ route('logout') }}" method="POST" class="dropdown-item-form">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item logout-btn">
                                                        <i class="fas fa-sign-out-alt"></i>
                                                        Cerrar Sesión
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    @endauth
                                    
                                    @guest
                                    <a href="{{ route('login') }}" class="navbar-item login-btn">
                                        <i class="fas fa-sign-in-alt"></i>
                                        Iniciar Sesión
                                    </a>
                                    @endguest
                                </div>
                            </div>
                        </nav>
                    `,
                    data() {
                        return {
                            mobileMenuOpen: false,
                            userDropdownOpen: false,
                            userName: 'Usuario'
                        }
                    },
                    methods: {
                        toggleMobileMenu() {
                            this.mobileMenuOpen = !this.mobileMenuOpen;
                        },
                        toggleUserDropdown() {
                            this.userDropdownOpen = !this.userDropdownOpen;
                        },
                        isActive(route) {
                            // Simular detección de ruta activa
                            const currentPath = window.location.pathname;
                            if (route === 'home' && currentPath === '/') return true;
                            if (route === 'cursos.*' && currentPath.includes('/asignaturas')) return true;
                            if (route === 'nosotros' && currentPath.includes('/nosotros')) return true;
                            if (route === 'contactanos.*' && currentPath.includes('/contactanos')) return true;
                            return false;
                        }
                    },
                    mounted() {
                        // Cerrar dropdowns al hacer click fuera
                        document.addEventListener('click', (e) => {
                            if (!e.target.closest('.navbar-dropdown')) {
                                this.userDropdownOpen = false;
                            }
                            if (!e.target.closest('.navbar-menu')) {
                                this.mobileMenuOpen = false;
                            }
                        });
                    }
                }
            }
        });
    }
});
</script>

<style scoped>
.navbar-dropdown {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    position: relative;
    z-index: 1000;
}

.navbar-brand {
    display: flex;
    align-items: center;
    padding: 1rem 1.5rem;
}

.brand-link {
    display: flex;
    align-items: center;
    color: white;
    text-decoration: none;
    font-size: 1.5rem;
    font-weight: bold;
    transition: transform 0.3s ease;
}

.brand-link:hover {
    transform: scale(1.05);
    color: white;
}

.brand-link i {
    margin-right: 10px;
    font-size: 1.8rem;
}

.navbar-toggle {
    display: none;
    flex-direction: column;
    cursor: pointer;
    padding: 1rem;
    position: absolute;
    right: 0;
    top: 0;
}

.navbar-toggle span {
    width: 25px;
    height: 3px;
    background: white;
    margin: 3px 0;
    transition: 0.3s;
}

.navbar-menu {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 1.5rem;
}

.navbar-start {
    display: flex;
    align-items: center;
    gap: 2rem;
}

.navbar-end {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.navbar-item {
    display: flex;
    align-items: center;
    color: white;
    text-decoration: none;
    padding: 0.75rem 1rem;
    border-radius: 8px;
    transition: all 0.3s ease;
    font-weight: 500;
}

.navbar-item:hover {
    background: rgba(255,255,255,0.1);
    transform: translateY(-2px);
    color: white;
}

.navbar-item.active {
    background: rgba(255,255,255,0.2);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.navbar-item i {
    margin-right: 8px;
    font-size: 1.1rem;
}

.navbar-dropdown {
    position: relative;
}

.dropdown-trigger {
    cursor: pointer;
}

.user-info {
    display: flex;
    align-items: center;
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    transition: background 0.3s ease;
}

.user-info:hover {
    background: rgba(255,255,255,0.1);
}

.user-avatar {
    width: 35px;
    height: 35px;
    background: rgba(255,255,255,0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 10px;
}

.user-name {
    margin-right: 8px;
    font-weight: 500;
}

.dropdown-arrow {
    transition: transform 0.3s ease;
}

.navbar-dropdown.is-active .dropdown-arrow {
    transform: rotate(180deg);
}

.dropdown-menu {
    position: absolute;
    top: 100%;
    right: 0;
    background: white;
    border-radius: 12px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.15);
    min-width: 200px;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-10px);
    transition: all 0.3s ease;
    z-index: 1001;
}

.navbar-dropdown.is-active .dropdown-menu {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.dropdown-content {
    padding: 0.5rem 0;
}

.dropdown-item {
    display: flex;
    align-items: center;
    padding: 0.75rem 1rem;
    color: #2c3e50;
    text-decoration: none;
    transition: background 0.3s ease;
    border: none;
    background: none;
    width: 100%;
    text-align: left;
    cursor: pointer;
}

.dropdown-item:hover {
    background: #f8f9fa;
    color: #2c3e50;
}

.dropdown-item i {
    margin-right: 10px;
    width: 16px;
    color: #6c757d;
}

.dropdown-divider {
    height: 1px;
    background: #e9ecef;
    margin: 0.5rem 0;
    border: none;
}

.dropdown-item-form {
    margin: 0;
}

.logout-btn {
    color: #dc3545 !important;
}

.logout-btn:hover {
    background: #f8d7da !important;
    color: #721c24 !important;
}

.login-btn {
    background: rgba(255,255,255,0.1);
    border: 2px solid rgba(255,255,255,0.3);
    border-radius: 25px;
    padding: 0.5rem 1.5rem;
    font-weight: 600;
    transition: all 0.3s ease;
}

.login-btn:hover {
    background: white;
    color: #667eea;
    border-color: white;
    transform: translateY(-2px);
}

@media (max-width: 768px) {
    .navbar-toggle {
        display: flex;
    }
    
    .navbar-menu {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        flex-direction: column;
        padding: 1rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        transform: translateY(-100%);
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }
    
    .navbar-menu.active {
        transform: translateY(0);
        opacity: 1;
        visibility: visible;
    }
    
    .navbar-start {
        flex-direction: column;
        width: 100%;
        gap: 0.5rem;
    }
    
    .navbar-end {
        flex-direction: column;
        width: 100%;
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid rgba(255,255,255,0.2);
    }
    
    .navbar-item {
        width: 100%;
        justify-content: center;
    }
    
    .dropdown-menu {
        position: static;
        box-shadow: none;
        background: rgba(255,255,255,0.1);
        margin-top: 0.5rem;
    }
}
</style>
