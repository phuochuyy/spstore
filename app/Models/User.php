<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Roles
    public const ROLE_CUSTOMER = 'customer';
    public const ROLE_STAFF = 'staff';
    public const ROLE_MANAGER = 'manager';
    public const ROLE_ADMIN = 'admin';

    // For backward compatibility
    public const ROLE_USER = self::ROLE_CUSTOMER;

    // Available roles (ordered by privilege level)
    public const ROLES = [
        self::ROLE_CUSTOMER => 'Customer',
        self::ROLE_STAFF => 'Staff',
        self::ROLE_MANAGER => 'Manager',
        self::ROLE_ADMIN => 'Admin',
    ];

    // Permissions
    public const PERMISSION_MANAGE_USERS = 'manage_users';
    public const PERMISSION_MANAGE_PRODUCTS = 'manage_products';
    public const PERMISSION_MANAGE_CATEGORIES = 'manage_categories';
    public const PERMISSION_MANAGE_ORDERS = 'manage_orders';
    public const PERMISSION_MANAGE_COUPONS = 'manage_coupons';
    public const PERMISSION_MANAGE_SHIPPING = 'manage_shipping';
    public const PERMISSION_VIEW_REPORTS = 'view_reports';
    public const PERMISSION_PROCESS_ORDERS = 'process_orders';
    public const PERMISSION_MANAGE_INVENTORY = 'manage_inventory';
    public const PERMISSION_MANAGE_REVIEWS = 'manage_reviews';

    // Role-Permission mapping
    protected const ROLE_PERMISSIONS = [
        self::ROLE_CUSTOMER => [
            // Customers can only manage their own data (handled separately)
        ],
        self::ROLE_STAFF => [
            self::PERMISSION_PROCESS_ORDERS,
            self::PERMISSION_MANAGE_INVENTORY,
            self::PERMISSION_VIEW_REPORTS,
        ],
        self::ROLE_MANAGER => [
            self::PERMISSION_MANAGE_PRODUCTS,
            self::PERMISSION_MANAGE_CATEGORIES,
            self::PERMISSION_MANAGE_ORDERS,
            self::PERMISSION_MANAGE_COUPONS,
            self::PERMISSION_MANAGE_SHIPPING,
            self::PERMISSION_MANAGE_REVIEWS,
            self::PERMISSION_VIEW_REPORTS,
            self::PERMISSION_PROCESS_ORDERS,
            self::PERMISSION_MANAGE_INVENTORY,
        ],
        self::ROLE_ADMIN => [
            self::PERMISSION_MANAGE_USERS,
            self::PERMISSION_MANAGE_PRODUCTS,
            self::PERMISSION_MANAGE_CATEGORIES,
            self::PERMISSION_MANAGE_ORDERS,
            self::PERMISSION_MANAGE_COUPONS,
            self::PERMISSION_MANAGE_SHIPPING,
            self::PERMISSION_MANAGE_REVIEWS,
            self::PERMISSION_VIEW_REPORTS,
            self::PERMISSION_PROCESS_ORDERS,
            self::PERMISSION_MANAGE_INVENTORY,
        ],
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relationships
    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(Cart::class);
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // Role checks
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isManager(): bool
    {
        return $this->role === self::ROLE_MANAGER;
    }

    public function isStaff(): bool
    {
        return $this->role === self::ROLE_STAFF;
    }

    public function isCustomer(): bool
    {
        return $this->role === self::ROLE_CUSTOMER;
    }

    // Backward compatibility
    public function isUser(): bool
    {
        return $this->isCustomer();
    }

    /**
     * Check if user is staff or higher (staff, manager, admin)
     */
    public function isStaffOrAbove(): bool
    {
        return in_array($this->role, [self::ROLE_STAFF, self::ROLE_MANAGER, self::ROLE_ADMIN]);
    }

    /**
     * Check if user is manager or higher (manager, admin)
     */
    public function isManagerOrAbove(): bool
    {
        return in_array($this->role, [self::ROLE_MANAGER, self::ROLE_ADMIN]);
    }

    /**
     * Check if user has a specific permission
     */
    public function hasPermission(string $permission): bool
    {
        $permissions = self::ROLE_PERMISSIONS[$this->role] ?? [];
        return in_array($permission, $permissions);
    }

    /**
     * Check if user has any of the given permissions
     */
    public function hasAnyPermission(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if ($this->hasPermission($permission)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Check if user has all of the given permissions
     */
    public function hasAllPermissions(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if (!$this->hasPermission($permission)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Get all permissions for this user
     */
    public function getPermissions(): array
    {
        return self::ROLE_PERMISSIONS[$this->role] ?? [];
    }

    /**
     * Get role display name
     */
    public function getRoleNameAttribute(): string
    {
        return self::ROLES[$this->role] ?? 'Unknown';
    }

    /**
     * Check if user can manage products (Manager, Admin)
     */
    public function canManageProducts(): bool
    {
        return $this->hasPermission(self::PERMISSION_MANAGE_PRODUCTS);
    }

    /**
     * Check if user can manage categories (Manager, Admin)
     */
    public function canManageCategories(): bool
    {
        return $this->hasPermission(self::PERMISSION_MANAGE_CATEGORIES);
    }

    /**
     * Check if user can manage orders (Manager, Admin)
     */
    public function canManageOrders(): bool
    {
        return $this->hasPermission(self::PERMISSION_MANAGE_ORDERS);
    }

    /**
     * Check if user can process orders (Staff, Manager, Admin)
     */
    public function canProcessOrders(): bool
    {
        return $this->hasPermission(self::PERMISSION_PROCESS_ORDERS);
    }

    /**
     * Check if user can manage inventory (Staff, Manager, Admin)
     */
    public function canManageInventory(): bool
    {
        return $this->hasPermission(self::PERMISSION_MANAGE_INVENTORY);
    }

    /**
     * Check if user can view reports (Staff, Manager, Admin)
     */
    public function canViewReports(): bool
    {
        return $this->hasPermission(self::PERMISSION_VIEW_REPORTS);
    }

    /**
     * Check if user can manage users (Admin only)
     */
    public function canManageUsers(): bool
    {
        return $this->hasPermission(self::PERMISSION_MANAGE_USERS);
    }
}
