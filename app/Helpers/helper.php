<?php

use App\Models\Group;
use App\Models\Menu;
use App\Models\Module;
use App\Models\Paciente;
use App\Models\RoleMenuPermission;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

function tempoDesdeCriacao($data)
{
    $agora = Carbon::now();
    $dataCriacao = Carbon::parse($data);
    $diferencaMinutos = abs($agora->diffInMinutes($dataCriacao));
    if ($diferencaMinutos < 1) {
        return 'Agora';
    }

    // Obtém a diferença em dias, horas e minutos
    $diferencaDias = $agora->diffInDays($dataCriacao);
    $diferencaHoras = $agora->diffInHours($dataCriacao) % 24;
    $diferencaMinutos = $diferencaMinutos % 60;

    // Monta a string de retorno
    $tempo = '';

    if ($diferencaDias > 0) {
        $tempo .= $diferencaDias . ' dia(s) ';
    }

    if ($diferencaHoras > 0) {
        $tempo .= $diferencaHoras . ' hora(s) ';
    }

    if ($diferencaMinutos > 0) {
        $tempo .= $diferencaMinutos . ' minuto(s)';
    }
    return trim($tempo);
}

function menusByRole(): array
{
    $user = auth()->user();
    $role = $user->role;
    if (! $user || ! $user->it_id_role) {
        return [];
    }

    // Action com vc_name = 'read' — ID fixo após seed, mas buscamos dinamicamente
    $readActionId = \App\Models\Action::where('vc_name', 'read')->value('id');

    if (! $readActionId) {
        return [];
    }
    $tree = [];
    if(in_array($role->vc_name, ['admin', 'super-admin'])){
        $tree = treeMenuAdmin();
    }else{
        $tree = treeMenuByPermissions($role, $readActionId);
    }

    return $tree;

}


function treeMenuByPermissions($role, $readActionId){
    $permissions = \App\Models\RoleMenuPermission::where('it_id_action', $readActionId)
    ->where('bl_granted', true)
    ->where('it_id_role', $role->id)
    ->with([
        'menu' => fn($q) => $q
            ->where('bl_is_active', true)
            ->orderBy('it_order'),
        'menu.group' => fn($q) => $q
            ->where('bl_is_active', true)
            ->orderBy('it_order'),
        'menu.group.module' => fn($q) => $q
            ->where('bl_is_active', true)
            ->orderBy('it_order'),
    ])
    ->get();

    $tree = [];

    foreach ($permissions as $permission) {
        $menu   = $permission->menu;
        $group  = $menu?->group;
        $module = $group?->module;

        // Saltar se qualquer nível estiver em falta ou inactivo
        if (! $menu || ! $group || ! $module) {
            continue;
        }

        $moduleKey = $module->vc_slug;
        $groupKey  = $group->vc_slug;

        if (! isset($tree[$moduleKey])) {
            $tree[$moduleKey] = [
                'label'  => $module->vc_name,
                'icon'   => $module->vc_icon,
                'order'  => $module->it_order ?? 0,
                'groups' => [],
            ];
        }

        if (! isset($tree[$moduleKey]['groups'][$groupKey])) {
            $tree[$moduleKey]['groups'][$groupKey] = [
                'label' => $group->vc_name,
                'icon'  => $group->vc_icon,
                'order' => $group->it_order ?? 0,
                'items' => [],
            ];
        }

        $tree[$moduleKey]['groups'][$groupKey]['items'][] = [
            'label'  => $menu->vc_name,
            'icon'   => $menu->vc_icon,
            'route'  => $menu->vc_route_name,
            'active' => $menu->vc_slug . '.*',
            'order'  => $menu->it_order ?? 0,
        ];
    }

    // Ordenar os três níveis por it_order
    uasort($tree, fn($a, $b) => $a['order'] <=> $b['order']);

    foreach ($tree as &$module) {
        uasort($module['groups'], fn($a, $b) => $a['order'] <=> $b['order']);
        foreach ($module['groups'] as &$group) {
            usort($group['items'], fn($a, $b) => $a['order'] <=> $b['order']);
        }
    }

    return $tree;
}

function treeMenuAdmin(){
    $menus = \App\Models\Menu::all();

    $tree = [];

    foreach ($menus as $menu) {
        $group  = $menu?->group;
        $module = $group?->module;

        // Saltar se qualquer nível estiver em falta ou inactivo
        if ( ! $group || ! $module) {
            continue;
        }

        $moduleKey = $module->vc_slug;
        $groupKey  = $group->vc_slug;

        if (! isset($tree[$moduleKey])) {
            $tree[$moduleKey] = [
                'label'  => $module->vc_name,
                'icon'   => $module->vc_icon,
                'order'  => $module->it_order ?? 0,
                'groups' => [],
            ];
        }

        if (! isset($tree[$moduleKey]['groups'][$groupKey])) {
            $tree[$moduleKey]['groups'][$groupKey] = [
                'label' => $group->vc_name,
                'icon'  => $group->vc_icon,
                'order' => $group->it_order ?? 0,
                'items' => [],
            ];
        }

        $tree[$moduleKey]['groups'][$groupKey]['items'][] = [
            'label'  => $menu->vc_name,
            'icon'   => $menu->vc_icon,
            'route'  => $menu->vc_route_name,
            'active' => $menu->vc_slug . '.*',
            'order'  => $menu->it_order ?? 0,
        ];
    }

    // Ordenar os três níveis por it_order
    uasort($tree, fn($a, $b) => $a['order'] <=> $b['order']);

    foreach ($tree as &$module) {
        uasort($module['groups'], fn($a, $b) => $a['order'] <=> $b['order']);
        foreach ($module['groups'] as &$group) {
            usort($group['items'], fn($a, $b) => $a['order'] <=> $b['order']);
        }
    }

    return $tree;
}


function menus(){
    $menus = Module::all();

    return $menus;
}

function users()
{
    return User::all();
}
function  upload( $file){
    $nomeFile = uniqid() . '.' . $file->getClientOriginalExtension();
    $caminhoFile = public_path('docs/files/imagens'); // Pasta de destino

    $file->move($caminhoFile, $nomeFile);
    return "docs/files/imagens/".$nomeFile;

}
function profile_photo_path($caminho){
    $caminho =isset($caminho)?$caminho->profile_photo_path:'perfil.png';
    return $caminho;

}
function my_profile_photo_path(){
    return Auth::check()? Auth::user()->profile_photo_path:'perfil.png';

}
?>
