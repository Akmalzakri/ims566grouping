<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;
use Authentication\PasswordHasher\DefaultPasswordHasher;
/**
 * User Entity
 *
 * Relationships:
 * - belongsTo Role
 * - hasMany Orders
 * - hasMany AuditLogs
 * - hasOne Cart
 */
class User extends Entity
{
    /**
     * Fields that can be mass assigned
     * using newEntity() or patchEntity().
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [

        /*
         * =========================================
         * DATABASE FIELDS
         * =========================================
         */

        'role_id' => true,

        'fullname' => true,

        'email' => true,

        'password' => true,

        /*
         * Validation-only field.
         *
         * This does not need to exist
         * in users database table.
         */
        'confirm_password' => true,

        'phone' => true,

        'address' => true,

        'created_at' => true,


        /*
         * =========================================
         * ASSOCIATION FIELDS
         * =========================================
         */

        /*
         * belongsTo Roles
         */
        'role' => true,

        /*
         * hasMany Orders
         */
        'orders' => true,

        /*
         * hasMany AuditLogs
         */
        'audit_logs' => true,

        /*
         * hasOne Carts
         *
         * CakePHP property name becomes:
         * $user->cart
         */
        'cart' => true,
    ];


    /**
     * Fields hidden from JSON output.
     *
     * Password remains hidden when entity
     * is converted to JSON or array output.
     *
     * @var array<string>
     */
    protected array $_hidden = [
        'password',
    ];

    /**
 * Hash password automatically.
 *
 * @param string|null $password Password.
 * @return string|null
 */
protected function _setPassword(?string $password): ?string
{
    if (
        $password === null ||
        $password === ''
    ) {
        return null;
    }

    return (new DefaultPasswordHasher())
        ->hash($password);
}
}