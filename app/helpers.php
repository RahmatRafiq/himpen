<?php

if (!function_exists('material_icon')) {
    /**
     * Generate Material Icon HTML
     */
    function material_icon($icon, $class = 'text-base', $attributes = [])
    {
        $attributeString = '';
        foreach ($attributes as $key => $value) {
            $attributeString .= " {$key}=\"{$value}\"";
        }
        
        return "<span class=\"material-icons {$class}\"{$attributeString}>{$icon}</span>";
    }
}

if (!function_exists('user_avatar')) {
    /**
     * Generate user avatar HTML
     */
    function user_avatar($user, $size = 'md', $class = '')
    {
        $sizeClass = match($size) {
            'sm' => 'w-8 h-8 text-xs',
            'md' => 'w-10 h-10 text-sm',
            'lg' => 'w-16 h-16 text-lg',
            'xl' => 'w-24 h-24 text-xl',
            default => 'w-10 h-10 text-sm'
        };
        
        $initials = strtoupper(substr($user->name, 0, 1));
        
        // Check if user has custom avatar
        if (isset($user->avatar) && $user->avatar && file_exists(public_path('images/avatars/' . $user->avatar))) {
            return "<div class=\"avatar\">
                        <div class=\"{$sizeClass} rounded-full {$class}\">
                            <img src=\"" . asset('images/avatars/' . $user->avatar) . "\" alt=\"{$user->name}\" />
                        </div>
                    </div>";
        }
        
        // Generate gradient based on user ID
        $gradients = [
            'bg-gradient-to-br from-primary to-secondary',
            'bg-gradient-to-br from-accent to-primary',
            'bg-gradient-to-br from-secondary to-accent',
            'bg-gradient-to-br from-info to-primary',
            'bg-gradient-to-br from-success to-info',
            'bg-gradient-to-br from-warning to-success',
            'bg-gradient-to-br from-error to-warning',
        ];
        
        $gradientIndex = $user->id % count($gradients);
        $gradient = $gradients[$gradientIndex];
        
        return "<div class=\"avatar placeholder\">
                    <div class=\"{$gradient} text-primary-content rounded-full {$sizeClass} {$class}\">
                        <span class=\"font-medium\">{$initials}</span>
                    </div>
                </div>";
    }
}

if (!function_exists('role_badge')) {
    /**
     * Generate role badge HTML
     */
    function role_badge($role, $size = 'sm')
    {
        $colors = [
            'admin' => 'badge-error',
            'moderator' => 'badge-warning', 
            'user' => 'badge-info',
            'editor' => 'badge-success',
            'viewer' => 'badge-ghost',
        ];
        
        $color = $colors[strtolower($role)] ?? 'badge-outline';
        $sizeClass = $size === 'sm' ? 'badge-sm' : '';
        
        return "<div class=\"badge {$color} {$sizeClass}\">" . ucfirst($role) . "</div>";
    }
}

if (!function_exists('permission_icon')) {
    /**
     * Get appropriate icon for permission type
     */
    function permission_icon($permission)
    {
        if (str_contains($permission, 'user')) {
            return 'people';
        } elseif (str_contains($permission, 'role')) {
            return 'security';
        } elseif (str_contains($permission, 'permission')) {
            return 'lock';
        } elseif (str_contains($permission, 'dashboard')) {
            return 'dashboard';
        } elseif (str_contains($permission, 'admin')) {
            return 'admin_panel_settings';
        } else {
            return 'settings';
        }
    }
}