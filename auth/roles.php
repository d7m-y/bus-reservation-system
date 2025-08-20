<?php

/**
 * AdminRoles class for managing user roles and permissions
 */
class AdminRoles {
    // Role constants
    const SUPER_ADMIN = 'super_admin';
    const ADMIN = 'admin';
    const MODERATOR = 'moderator';
    const VIEWER = 'viewer';
    
    // Role hierarchy (higher number = more permissions)
    private static $roleHierarchy = [
        self::VIEWER => 1,
        self::MODERATOR => 2,
        self::ADMIN => 3,
        self::SUPER_ADMIN => 4
    ];
    
    /**
     * Check if a user can access admin panel
     * @param string $username
     * @return bool
     */
    public static function canAccessAdmin($username) {
        // For now, all users with valid sessions can access admin
        // In production, you would check against database
        return !empty($username);
    }
    
    /**
     * Check if a role has permission to perform an action
     * @param string $userRole
     * @param string $requiredRole
     * @return bool
     */
    public static function hasPermission($userRole, $requiredRole) {
        $userLevel = self::$roleHierarchy[$userRole] ?? 0;
        $requiredLevel = self::$roleHierarchy[$requiredRole] ?? 0;
        
        return $userLevel >= $requiredLevel;
    }
    
    /**
     * Get all available roles
     * @return array
     */
    public static function getAllRoles() {
        return array_keys(self::$roleHierarchy);
    }
    
    /**
     * Get role display name
     * @param string $role
     * @return string
     */
    public static function getRoleDisplayName($role) {
        $displayNames = [
            self::SUPER_ADMIN => 'Super Admin',
            self::ADMIN => 'Admin',
            self::MODERATOR => 'Moderator',
            self::VIEWER => 'Viewer'
        ];
        
        return $displayNames[$role] ?? ucfirst($role);
    }
    
    /**
     * Check if user can manage buses
     * @param string $userRole
     * @return bool
     */
    public static function canManageBuses($userRole) {
        return self::hasPermission($userRole, self::MODERATOR);
    }
    
    /**
     * Check if user can manage users
     * @param string $userRole
     * @return bool
     */
    public static function canManageUsers($userRole) {
        return self::hasPermission($userRole, self::ADMIN);
    }
    
    /**
     * Check if user can view system settings
     * @param string $userRole
     * @return bool
     */
    public static function canViewSettings($userRole) {
        return self::hasPermission($userRole, self::SUPER_ADMIN);
    }
}

?>