<?php

namespace App\Http\Middleware;

use Closure;
use App\Enums\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Role
{
    public function handle_01(Request $request, Closure $next, string $role): mixed
    {
        // Log::info('Entró en middleware de Role', ['user' => Auth::user()?->email, 'role' => $role]);

        return $next($request);
    }
    public function handle_00($request, Closure $next)
    {
        $user = $request->user(); // Obtener el usuario autenticado
        if ($user) {
            Log::info('Usuario autenticado en middleware de roles', ['role' => $user->role]);
        }

        // if ($user && $user->isAdmin()) {
        if ($user && $user->role === UserRole::ADMIN) {
            return $next($request); // Continuar si el usuario tiene el rol adecuado
        }

        Log::warning('Acceso denegado - El usuario no tiene el rol adecuado', ['role' => $user->role ?? 'No autenticado']);
        return response()->json(['error' => 'Forbidden'], 403); // Responder 403 si no tiene el rol adecuado
    }
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    // public function handle(Request $request, Closure $next): Response
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Log::info('Middleware role ejecutado para la ruta: ' . $request->path());
        // Log::info('User Role:', ['role' => auth()->user()->role]);
        // Log::info('Middleware role ejecutado', [
        //     'expected_role' => 'admin',
        //     'user_role' => auth()->user()->role->value, // Accede a la propiedad 'value'
        // ]);
        // dd('Middleware Role ejecutado');
        // si no está identificado, no se le permite acceder
        // if (!Auth::check()) {
        //     // return redirect('login');
        //     // - Para un caso de API, se puede retornar un error 403
        //     abort(403, 'No tienes permisos para acceder a esta ruta');
        // }

        if (!Auth::check()) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Unauthorized'], 403)
                : redirect('login');
        }

        // se obtiene el usuario identificado
        /** @var \App\Models\User|null $user */
        // $user = Auth::user();
        $user = $request->user();
        // dd('Usuario en middleware de roles:', $user); // Verifica si el middleware se ejecuta
        // dd('Role del usuario:', $user->role);

        // si el usuario es SUPER_ADMIN, se le da acceso a todo
        if ($user?->isSuperAdmin())
            return $next($request);

        // si no es SUPER_ADMIN y uno de los roles en las rutas es "super_admin", no se le permite acceder
        if (in_array('super_admin', $roles))
            return redirect('dashboard');

        // si el usuario es ADMIN, se le da acceso; ya no es necesario permisos de root (SUPER_ADMIN)
        // if ($user?->isAdmin()) {
        //     // dd('El usuario es ADMIN');
        //     return $next($request);
        // }
        // ===================================================================
        // - Así SI
        // if ($user && $user->isAdmin()) {
        //     return $next($request);
        // }
        // - Así SI también
        if ($user?->isAdmin())
            return $next($request);

        // en otro caso, podrá acceder si el usuario tiene permisos con su rol, es decir, si su rol está en la lista de roles permitidos
        foreach ($roles as $role) {
            // if ($user?->role->name === $role)
            //     return $next($request);
            if ($user?->role->value === $role)
                return $next($request);
        }

        // si no se cumple ninguna de las condiciones anteriores es que no tiene permisos
        return redirect('login');
        // - Para un caso de API, se puede retornar un error 403
        // dump('respuesta 403', 'No tienes permisos para acceder a esta ruta. :(');
        // abort(403, 'No tienes permisos para acceder a esta ruta. :(');
    }
}
