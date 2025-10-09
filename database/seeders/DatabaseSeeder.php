<?php

namespace Database\Seeders;

use App\Models\Curso;
use App\Models\User;
use App\Models\Categoria;
use App\Models\Post;
use App\Models\Role;
use App\Models\Tag;
use App\Models\Video;
use App\Models\Profile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Limpiar datos existentes (opcional)
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        User::truncate();
        Curso::truncate();
        Categoria::truncate();
        Post::truncate();
        Role::truncate();
        Tag::truncate();
        Video::truncate();
        Profile::truncate();
        \DB::table('role_user')->truncate();
        \DB::table('taggables')->truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        echo "🌱 Creando datos para la base de datos...\n\n";

        // 1. Crear Roles
        echo "📌 Creando Roles...\n";
        $adminRole = Role::create(['name' => 'Admin']);
        $editorRole = Role::create(['name' => 'Editor']);
        $autorRole = Role::create(['name' => 'Autor']);
        $moderadorRole = Role::create(['name' => 'Moderador']);
        $suscriptorRole = Role::create(['name' => 'Suscriptor']);
        echo "   ✓ 5 roles creados\n\n";

        // 2. Crear Usuario Admin
        echo "👤 Creando Usuario Administrador...\n";
        $admin = User::create([
            'name' => 'Administrador',
            'email' => 'admin@blog.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $admin->profile()->create([
            'title' => 'Administrador',
            'biografia' => 'Administrador principal del blog',
            'website' => 'blog.com',
        ]);
        // Asignar rol de admin
        \DB::table('role_user')->insert([
            'user_id' => $admin->id,
            'role_id' => $adminRole->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        echo "   ✓ Usuario: admin@blog.com\n";
        echo "   ✓ Contraseña: password\n\n";

        // 3. Crear más usuarios
        echo "👥 Creando usuarios...\n";
        $users = User::factory(15)->create();
        
        // Crear perfiles para usuarios
        foreach ($users as $user) {
            Profile::factory()->create([
                'user_id' => $user->id,
            ]);
            
            // Asignar roles aleatorios
            $randomRole = collect([$editorRole, $autorRole, $moderadorRole, $suscriptorRole])->random();
            \DB::table('role_user')->insert([
                'user_id' => $user->id,
                'role_id' => $randomRole->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        echo "   ✓ 15 usuarios creados con perfiles y roles\n\n";

        // 4. Crear Categorías
        echo "📂 Creando categorías...\n";
        $categorias = [];
        $categoriasNombres = [
            'Tecnología' => 'Todo sobre las últimas tendencias en tecnología',
            'Programación' => 'Tutoriales y recursos para programadores',
            'Diseño Web' => 'Diseño UI/UX y desarrollo frontend',
            'Marketing Digital' => 'Estrategias de marketing online',
            'Negocios' => 'Emprendimiento y gestión empresarial',
            'Desarrollo Personal' => 'Crecimiento personal y productividad',
            'Educación' => 'Recursos educativos y aprendizaje',
        ];

        foreach ($categoriasNombres as $nombre => $descripcion) {
            $categorias[] = Categoria::create([
                'name' => $nombre,
                'body' => $descripcion,
            ]);
        }
        echo "   ✓ 7 categorías creadas\n\n";

        // 5. Crear Tags
        echo "🏷️  Creando tags...\n";
        $tagsNombres = [
            'PHP', 'Laravel', 'JavaScript', 'Vue.js', 'React', 
            'Node.js', 'MySQL', 'CSS', 'HTML', 'Python',
            'Bootstrap', 'Tailwind', 'API REST', 'Git', 'Docker'
        ];
        
        $tags = [];
        foreach ($tagsNombres as $tagNombre) {
            $tags[] = Tag::create(['name' => $tagNombre]);
        }
        echo "   ✓ 15 tags creados\n\n";

        // 6. Crear Cursos
        echo "📚 Creando cursos...\n";
        Curso::factory(30)->create();
        echo "   ✓ 30 cursos creados\n\n";

        // 7. Crear Posts
        echo "📝 Creando posts...\n";
        $allUsers = User::all();
        $faker = \Faker\Factory::create();
        foreach ($categorias as $categoria) {
            $postsCount = rand(3, 7);
            for ($i = 0; $i < $postsCount; $i++) {
                $post = Post::create([
                    'name' => $faker->sentence(rand(5, 10)),
                    'body' => $faker->paragraphs(rand(3, 8), true),
                    'user_id' => $allUsers->random()->id,
                    'categoria_id' => $categoria->id,
                ]);

                // Asignar tags aleatorios a cada post
                $randomTags = collect($tags)->random(rand(2, 5));
                foreach ($randomTags as $tag) {
                    \DB::table('taggables')->insert([
                        'taggable_id' => $post->id,
                        'taggable_type' => 'App\\Models\\Post',
                        'tag_id' => $tag->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
        $totalPosts = Post::count();
        echo "   ✓ $totalPosts posts creados con tags\n\n";

        // 8. Crear Videos
        echo "🎥 Creando videos...\n";
        Video::factory(20)->create();
        echo "   ✓ 20 videos creados\n\n";

        // Resumen final
        echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        echo "✅ BASE DE DATOS POBLADA EXITOSAMENTE\n";
        echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
        echo "📊 Resumen:\n";
        echo "   • Usuarios: " . User::count() . "\n";
        echo "   • Perfiles: " . Profile::count() . "\n";
        echo "   • Roles: " . Role::count() . "\n";
        echo "   • Categorías: " . Categoria::count() . "\n";
        echo "   • Posts: " . Post::count() . "\n";
        echo "   • Tags: " . Tag::count() . "\n";
        echo "   • Cursos: " . Curso::count() . "\n";
        echo "   • Videos: " . Video::count() . "\n\n";
        echo "🔐 Credenciales de Admin:\n";
        echo "   Email: admin@blog.com\n";
        echo "   Contraseña: password\n\n";
        echo "💡 Todos los usuarios tienen la contraseña: password\n\n";
    }
}
