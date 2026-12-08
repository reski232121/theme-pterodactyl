<?php

namespace Pterodactyl\Http\Middleware;

use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class EnforceAdminRole
{
    /**
     * A root administrator without a role keeps full access. When a role is set
     * the admin route section must appear in that role's permission list.
     *
     * @throws AccessDeniedHttpException
     */
    public function handle(Request $request, \Closure $next): mixed
    {
        $user = $request->user();

        if (!$user || !$user->root_admin) {
            throw new AccessDeniedHttpException();
        }

        $role = $user->admin_role ?: 'full';
        $roles = config('admin_roles.roles', []);
        $permissions = $roles[$role]['permissions'] ?? ['*'];

        if (in_array('*', $permissions, true)) {
            return $next($request);
        }

        $section = $this->section($request->route()?->getName());

        if (is_null($section) || in_array($section, $permissions, true)) {
            return $next($request);
        }

        throw new AccessDeniedHttpException();
    }

    /**
     * Map a route name such as "admin.servers.view" to its admin section.
     */
    private function section(?string $name): ?string
    {
        if (!$name || !str_starts_with($name, 'admin.')) {
            return null;
        }

        $section = explode('.', $name)[1] ?? 'index';

        return $section === 'index' ? 'overview' : $section;
    }
}
