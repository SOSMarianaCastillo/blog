<template>
  <div class="dashboard-container">
    <div class="dashboard-header">
      <h1 class="dashboard-title">
        <i class="fas fa-tachometer-alt"></i>
        Panel de Control
      </h1>
      <div class="dashboard-stats">
        <div class="stat-card" v-for="stat in stats" :key="stat.id">
          <div class="stat-icon">
            <i :class="stat.icon"></i>
          </div>
          <div class="stat-content">
            <h3>{{ stat.value }}</h3>
            <p>{{ stat.label }}</p>
          </div>
        </div>
      </div>
    </div>
    
    <div class="dashboard-content">
      <div class="dashboard-grid">
        <div class="dashboard-card">
          <h3><i class="fas fa-chart-line"></i> Actividad Reciente</h3>
          <div class="activity-list">
            <div v-for="activity in actividades" :key="activity.id" class="activity-item">
              <div class="activity-icon">
                <i :class="activity.icon"></i>
              </div>
              <div class="activity-content">
                <p>{{ activity.description }}</p>
                <span class="activity-time">{{ activity.time }}</span>
              </div>
            </div>
          </div>
        </div>
        
        <div class="dashboard-card">
          <h3><i class="fas fa-tasks"></i> Acciones Rápidas</h3>
          <div class="quick-actions">
            <a href="/asignaturas/crear" class="action-btn">
              <i class="fas fa-plus"></i>
              Nuevo Curso
            </a>
            <a href="/contactanos" class="action-btn">
              <i class="fas fa-envelope"></i>
              Ver Mensajes
            </a>
            <a href="/asignaturas" class="action-btn">
              <i class="fas fa-list"></i>
              Gestionar Cursos
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'DashboardComponent',
  data() {
    return {
      stats: [
        {
          id: 1,
          icon: 'fas fa-book',
          value: 12,
          label: 'Total Cursos'
        },
        {
          id: 2,
          icon: 'fas fa-users',
          value: 8,
          label: 'Usuarios Activos'
        },
        {
          id: 3,
          icon: 'fas fa-envelope',
          value: 5,
          label: 'Mensajes'
        }
      ],
      actividades: [
        {
          id: 1,
          icon: 'fas fa-plus-circle',
          description: 'Nuevo curso creado',
          time: 'Hace 2 horas'
        },
        {
          id: 2,
          icon: 'fas fa-envelope',
          description: 'Mensaje recibido',
          time: 'Hace 4 horas'
        },
        {
          id: 3,
          icon: 'fas fa-edit',
          description: 'Curso actualizado',
          time: 'Ayer'
        }
      ]
    }
  },
  mounted() {
    this.loadStats();
  },
  methods: {
    loadStats() {
      // Aquí podrías hacer llamadas a API para cargar datos reales
      console.log('Dashboard cargado');
    }
  }
}
</script>

<style scoped>
.dashboard-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
}

.dashboard-header {
  margin-bottom: 30px;
}

.dashboard-title {
  color: #2c3e50;
  margin-bottom: 20px;
  font-size: 2.5rem;
  font-weight: 300;
}

.dashboard-title i {
  margin-right: 15px;
  color: #3498db;
}

.dashboard-stats {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 20px;
  margin-bottom: 30px;
}

.stat-card {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  padding: 25px;
  border-radius: 15px;
  display: flex;
  align-items: center;
  box-shadow: 0 10px 30px rgba(0,0,0,0.1);
  transition: transform 0.3s ease;
}

.stat-card:hover {
  transform: translateY(-5px);
}

.stat-icon {
  font-size: 2.5rem;
  margin-right: 20px;
  opacity: 0.8;
}

.stat-content h3 {
  font-size: 2rem;
  margin: 0;
  font-weight: bold;
}

.stat-content p {
  margin: 5px 0 0 0;
  opacity: 0.9;
  font-size: 0.9rem;
}

.dashboard-grid {
  display: grid;
  grid-template-columns: 2fr 1fr;
  gap: 30px;
}

.dashboard-card {
  background: white;
  border-radius: 15px;
  padding: 25px;
  box-shadow: 0 5px 20px rgba(0,0,0,0.08);
  border: 1px solid #e9ecef;
}

.dashboard-card h3 {
  color: #2c3e50;
  margin-bottom: 20px;
  font-size: 1.3rem;
  display: flex;
  align-items: center;
}

.dashboard-card h3 i {
  margin-right: 10px;
  color: #3498db;
}

.activity-list {
  max-height: 300px;
  overflow-y: auto;
}

.activity-item {
  display: flex;
  align-items: center;
  padding: 15px 0;
  border-bottom: 1px solid #f1f3f4;
}

.activity-item:last-child {
  border-bottom: none;
}

.activity-icon {
  width: 40px;
  height: 40px;
  background: #e3f2fd;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-right: 15px;
  color: #2196f3;
}

.activity-content p {
  margin: 0;
  color: #2c3e50;
  font-weight: 500;
}

.activity-time {
  color: #7f8c8d;
  font-size: 0.85rem;
}

.quick-actions {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.action-btn {
  display: flex;
  align-items: center;
  padding: 15px 20px;
  background: #f8f9fa;
  border: 2px solid #e9ecef;
  border-radius: 10px;
  text-decoration: none;
  color: #2c3e50;
  transition: all 0.3s ease;
  font-weight: 500;
}

.action-btn:hover {
  background: #3498db;
  color: white;
  border-color: #3498db;
  transform: translateX(5px);
}

.action-btn i {
  margin-right: 10px;
  font-size: 1.1rem;
}

@media (max-width: 768px) {
  .dashboard-grid {
    grid-template-columns: 1fr;
  }
  
  .dashboard-stats {
    grid-template-columns: 1fr;
  }
}
</style>
