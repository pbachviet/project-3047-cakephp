<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Inquiry Entity
 *
 * @property string $id
 * @property \Cake\I18n\DateTime $inquiry_time
 * @property bool $complete
 * @property string|null $phonenumber
 * @property string $message
 * @property string|null $inquiry_type
 * @property string $email
 * @property string|null $user_id
 *
 * @property \App\Model\Entity\User $user
 */
class Inquiry extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'inquiry_time' => true,
        'complete' => true,
        'phonenumber' => true,
        'message' => true,
        'inquiry_type' => true,
        'email' => true,
        'user_id' => true,
        'user' => true,
        'user_name' => true,
    ];
}

