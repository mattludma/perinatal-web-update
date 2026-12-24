<?php

namespace App\Application\Sonata\UserBundle\Entity;

use Sonata\UserBundle\Entity\BaseUser;

/**
 * Application user, mapped in Resources/config/doctrine/User.orm.xml.
 */
class User extends BaseUser
{
    /**
     * @var int $id
     */
    protected $id;

    public function __construct()
    {
        $this->enabled = true;

        $this->password = '-';
    }

    /**
     * Get id
     *
     * @return int $id
     */
    public function getId()
    {
        return $this->id;
    }
}
