<template>
  <div class="welcome-container">
    <!-- Hero Section -->
    <section class="hero-section">
      <div class="hero-content">
        <div class="hero-text">
          <h1 class="hero-title">
            <span class="gradient-text">Bienvenido a EduPlatform</span>
          </h1>
          <p class="hero-subtitle">
            La plataforma educativa más completa para aprender y enseñar
          </p>
          <div class="hero-buttons">
            <a href="/asignaturas" class="btn btn-primary">
              <i class="fas fa-book"></i>
              Ver Cursos
            </a>
            <a href="/nosotros" class="btn btn-outline">
              <i class="fas fa-info-circle"></i>
              Conocer Más
            </a>
          </div>
        </div>
        <div class="hero-image">
          <div class="floating-cards">
            <div class="card card-1" :style="{ transform: 'translateY(' + card1Y + 'px)' }">
              <i class="fas fa-graduation-cap"></i>
              <span>Educación</span>
            </div>
            <div class="card card-2" :style="{ transform: 'translateY(' + card2Y + 'px)' }">
              <i class="fas fa-users"></i>
              <span>Comunidad</span>
            </div>
            <div class="card card-3" :style="{ transform: 'translateY(' + card3Y + 'px)' }">
              <i class="fas fa-chart-line"></i>
              <span>Progreso</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
      <div class="container">
        <h2 class="section-title">¿Por qué elegir EduPlatform?</h2>
        <div class="features-grid">
          <div class="feature-card" v-for="feature in features" :key="feature.id">
            <div class="feature-icon">
              <i :class="feature.icon"></i>
            </div>
            <h3>{{ feature.title }}</h3>
            <p>{{ feature.description }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
      <div class="container">
        <div class="stats-grid">
          <div class="stat-item" v-for="stat in stats" :key="stat.id">
            <div class="stat-number">{{ stat.value }}</div>
            <div class="stat-label">{{ stat.label }}</div>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
      <div class="container">
        <div class="cta-content">
          <h2>¿Listo para comenzar tu viaje educativo?</h2>
          <p>Únete a miles de estudiantes que ya están aprendiendo con nosotros</p>
          <a href="/asignaturas" class="btn btn-primary btn-large">
            <i class="fas fa-rocket"></i>
            Comenzar Ahora
          </a>
        </div>
      </div>
    </section>
  </div>
</template>

<script>
export default {
  name: 'WelcomeComponent',
  data() {
    return {
      card1Y: 0,
      card2Y: 0,
      card3Y: 0,
      features: [
        {
          id: 1,
          icon: 'fas fa-book-open',
          title: 'Cursos Diversos',
          description: 'Accede a una amplia variedad de cursos diseñados por expertos en cada materia.'
        },
        {
          id: 2,
          icon: 'fas fa-users',
          title: 'Comunidad Activa',
          description: 'Conecta con otros estudiantes y profesores en un ambiente colaborativo.'
        },
        {
          id: 3,
          icon: 'fas fa-mobile-alt',
          title: 'Acceso Móvil',
          description: 'Aprende desde cualquier lugar con nuestra aplicación móvil optimizada.'
        },
        {
          id: 4,
          icon: 'fas fa-certificate',
          title: 'Certificaciones',
          description: 'Obtén certificados reconocidos al completar tus cursos exitosamente.'
        }
      ],
      stats: [
        { id: 1, value: '1000+', label: 'Estudiantes Activos' },
        { id: 2, value: '50+', label: 'Cursos Disponibles' },
        { id: 3, value: '95%', label: 'Satisfacción' },
        { id: 4, value: '24/7', label: 'Soporte' }
      ]
    }
  },
  mounted() {
    this.animateCards();
  },
  methods: {
    animateCards() {
      setInterval(() => {
        this.card1Y = Math.sin(Date.now() / 2000) * 10;
        this.card2Y = Math.sin(Date.now() / 2000 + Math.PI / 3) * 10;
        this.card3Y = Math.sin(Date.now() / 2000 + Math.PI / 1.5) * 10;
      }, 50);
    }
  }
}
</script>

<style scoped>
.welcome-container {
  min-height: 100vh;
}

.hero-section {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  padding: 80px 0;
  position: relative;
  overflow: hidden;
}

.hero-section::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
  opacity: 0.3;
}

.hero-content {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 20px;
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 60px;
  align-items: center;
  position: relative;
  z-index: 1;
}

.hero-title {
  font-size: 3.5rem;
  font-weight: 700;
  margin-bottom: 20px;
  line-height: 1.2;
}

.gradient-text {
  background: linear-gradient(45deg, #fff, #f0f8ff);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.hero-subtitle {
  font-size: 1.3rem;
  margin-bottom: 40px;
  opacity: 0.9;
  line-height: 1.6;
}

.hero-buttons {
  display: flex;
  gap: 20px;
  flex-wrap: wrap;
}

.btn {
  display: inline-flex;
  align-items: center;
  padding: 15px 30px;
  border-radius: 50px;
  text-decoration: none;
  font-weight: 600;
  font-size: 1.1rem;
  transition: all 0.3s ease;
  border: 2px solid transparent;
}

.btn i {
  margin-right: 10px;
  font-size: 1.2rem;
}

.btn-primary {
  background: white;
  color: #667eea;
  box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.btn-primary:hover {
  transform: translateY(-3px);
  box-shadow: 0 15px 40px rgba(0,0,0,0.3);
  color: #667eea;
}

.btn-outline {
  background: transparent;
  color: white;
  border-color: white;
}

.btn-outline:hover {
  background: white;
  color: #667eea;
}

.btn-large {
  padding: 20px 40px;
  font-size: 1.2rem;
}

.hero-image {
  display: flex;
  justify-content: center;
  align-items: center;
  position: relative;
}

.floating-cards {
  position: relative;
  width: 300px;
  height: 300px;
}

.card {
  position: absolute;
  background: rgba(255,255,255,0.1);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255,255,255,0.2);
  border-radius: 20px;
  padding: 20px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  color: white;
  font-weight: 600;
  transition: all 0.3s ease;
}

.card i {
  font-size: 2rem;
  margin-bottom: 10px;
}

.card-1 {
  top: 20px;
  left: 50px;
  width: 120px;
  height: 120px;
}

.card-2 {
  top: 100px;
  right: 20px;
  width: 100px;
  height: 100px;
}

.card-3 {
  bottom: 50px;
  left: 20px;
  width: 110px;
  height: 110px;
}

.features-section {
  padding: 100px 0;
  background: #f8f9fa;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 20px;
}

.section-title {
  text-align: center;
  font-size: 2.5rem;
  color: #2c3e50;
  margin-bottom: 60px;
  font-weight: 700;
}

.features-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 40px;
}

.feature-card {
  background: white;
  padding: 40px 30px;
  border-radius: 20px;
  text-align: center;
  box-shadow: 0 10px 40px rgba(0,0,0,0.1);
  transition: transform 0.3s ease;
  border: 1px solid #e9ecef;
}

.feature-card:hover {
  transform: translateY(-10px);
}

.feature-icon {
  width: 80px;
  height: 80px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 30px;
  color: white;
  font-size: 2rem;
}

.feature-card h3 {
  font-size: 1.5rem;
  color: #2c3e50;
  margin-bottom: 15px;
  font-weight: 600;
}

.feature-card p {
  color: #6c757d;
  line-height: 1.6;
  font-size: 1.1rem;
}

.stats-section {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  padding: 80px 0;
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 40px;
  text-align: center;
}

.stat-item {
  padding: 20px;
}

.stat-number {
  font-size: 3rem;
  font-weight: 700;
  margin-bottom: 10px;
  color: white;
}

.stat-label {
  font-size: 1.2rem;
  opacity: 0.9;
  font-weight: 500;
}

.cta-section {
  background: #2c3e50;
  color: white;
  padding: 100px 0;
  text-align: center;
}

.cta-content h2 {
  font-size: 2.5rem;
  margin-bottom: 20px;
  font-weight: 700;
}

.cta-content p {
  font-size: 1.3rem;
  margin-bottom: 40px;
  opacity: 0.9;
}

@media (max-width: 768px) {
  .hero-content {
    grid-template-columns: 1fr;
    text-align: center;
  }
  
  .hero-title {
    font-size: 2.5rem;
  }
  
  .hero-buttons {
    justify-content: center;
  }
  
  .floating-cards {
    width: 250px;
    height: 250px;
  }
  
  .card {
    padding: 15px;
  }
  
  .card-1, .card-2, .card-3 {
    width: 80px;
    height: 80px;
  }
  
  .card i {
    font-size: 1.5rem;
  }
  
  .features-grid {
    grid-template-columns: 1fr;
  }
  
  .stats-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}
</style>
