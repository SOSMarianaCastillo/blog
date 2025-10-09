# ¿Por qué se borra la información de la base de datos?

## Causas Comunes en XAMPP + Laravel

### 1. **Motor de Almacenamiento MEMORY (Más Probable)**
Las tablas creadas con motor MEMORY se borran cuando:
- Reinicias el servidor MySQL de XAMPP
- Reinicias tu computadora
- XAMPP se cierra

**SOLUCIÓN:**
Verifica que tus tablas usen InnoDB (permanente) y no MEMORY (temporal):

```sql
-- En phpMyAdmin o MySQL, ejecuta:
USE blog;
SHOW TABLE STATUS;
```

Si ves `Engine: MEMORY`, cambia a InnoDB:

```sql
ALTER TABLE nombre_tabla ENGINE=InnoDB;
```

Para todas las tablas principales:
```sql
ALTER TABLE users ENGINE=InnoDB;
ALTER TABLE cursos ENGINE=InnoDB;
ALTER TABLE posts ENGINE=InnoDB;
ALTER TABLE categorias ENGINE=InnoDB;
ALTER TABLE roles ENGINE=InnoDB;
ALTER TABLE role_user ENGINE=InnoDB;
ALTER TABLE tags ENGINE=InnoDB;
ALTER TABLE taggables ENGINE=InnoDB;
ALTER TABLE profiles ENGINE=InnoDB;
```

### 2. **Ejecutando migraciones con --fresh o --seed por error**
Si alguien ejecuta estos comandos, se borra todo:

```bash
php artisan migrate:fresh  # ❌ BORRA TODO
php artisan migrate:refresh # ❌ BORRA TODO
php artisan db:seed         # ⚠️ Puede duplicar o resetear datos
```

**SOLUCIÓN:**
- Solo usa `php artisan migrate` para nuevas migraciones
- NO uses `migrate:fresh` o `migrate:refresh` en producción

### 3. **Configuración de XAMPP con Bases de Datos Temporales**
XAMPP a veces crea bases de datos en directorios temporales.

**SOLUCIÓN:**
Verifica la ubicación de los datos en `C:\xampp\mysql\data\blog\`
- Si existe, tus datos están almacenados correctamente
- Si NO existe, la base de datos está en RAM o temporal

### 4. **Variable tmpdir de MySQL**
MySQL puede estar configurado para usar carpetas temporales.

**SOLUCIÓN:**
Edita `C:\xampp\mysql\bin\my.ini` y verifica:
```ini
[mysqld]
datadir="C:/xampp/mysql/data"
# NO debe tener tmpdir apuntando a una carpeta temporal del sistema
```

Después reinicia MySQL desde el Panel de Control de XAMPP.

### 5. **Script o Tarea Programada**
Alguien podría haber configurado una tarea que ejecuta comandos de limpieza.

**SOLUCIÓN:**
Busca en:
- Task Scheduler de Windows
- Scripts en `app/Console/Kernel.php` (schedule method)
- Archivos .bat o .sh en tu proyecto

---

## Pasos Inmediatos para Verificar

1. **Verifica el motor de las tablas:**
   ```bash
   php artisan tinker
   ```
   Luego ejecuta:
   ```php
   DB::select("SHOW TABLE STATUS FROM blog");
   ```

2. **Verifica que la carpeta de datos exista:**
   Navega a `C:\xampp\mysql\data\blog\` 
   Deberías ver archivos `.frm`, `.ibd` para cada tabla

3. **Revisa los logs de MySQL:**
   Abre `C:\xampp\mysql\data\mysql_error.log`
   Busca mensajes sobre tablas que se eliminan o recrean

4. **Comprueba la configuración:**
   ```bash
   php artisan config:clear
   php artisan cache:clear
   ```

---

## Solución Recomendada (Más Probable)

El problema más común es el **Motor MEMORY**. Ejecuta esto en phpMyAdmin o línea de comandos MySQL:

```sql
USE blog;

-- Cambia TODAS las tablas a InnoDB
ALTER TABLE users ENGINE=InnoDB;
ALTER TABLE cursos ENGINE=InnoDB;
ALTER TABLE posts ENGINE=InnoDB;
ALTER TABLE categorias ENGINE=InnoDB;
ALTER TABLE roles ENGINE=InnoDB;
ALTER TABLE role_user ENGINE=InnoDB;
ALTER TABLE tags ENGINE=InnoDB;
ALTER TABLE taggables ENGINE=InnoDB;
ALTER TABLE profiles ENGINE=InnoDB;
ALTER TABLE sessions ENGINE=InnoDB;
ALTER TABLE password_resets ENGINE=InnoDB;
ALTER TABLE failed_jobs ENGINE=InnoDB;
ALTER TABLE migrations ENGINE=InnoDB;
```

Después, tus datos permanecerán incluso al reiniciar XAMPP.

---

## Prevención Futura

Para asegurar que SIEMPRE uses InnoDB, actualiza tus migraciones:

En `config/database.php`, asegúrate de tener:
```php
'mysql' => [
    // ... otras configuraciones
    'engine' => 'InnoDB',  // ← Agrega esta línea
],
```

---

¿Necesitas ayuda con alguna de estas soluciones?
