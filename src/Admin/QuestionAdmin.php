<?php

declare(strict_types=1);

namespace App\Admin;

use App\Constant\Contact\QuestionStatus;
use Sonata\AdminBundle\Admin\AbstractAdmin;
use Sonata\AdminBundle\Datagrid\DatagridInterface;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Route\RouteCollectionInterface;
use Sonata\AdminBundle\Show\ShowMapper;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

final class QuestionAdmin extends AbstractAdmin
{
    protected function configureDefaultSortValues(array &$sortValues): void
    {
        $sortValues[DatagridInterface::PAGE] = 1;
        $sortValues[DatagridInterface::PER_PAGE] = 32;
        $sortValues[DatagridInterface::SORT_ORDER] = 'ASC';
        $sortValues[DatagridInterface::SORT_BY] = 'added';
    }

    protected function configureRoutes(RouteCollectionInterface $collection): void
    {
        $collection->remove('create');
    }

    protected function configureDatagridFilters(DatagridMapper $datagridMapper): void
    {
        $datagridMapper
            ->add('added',null, array(
                'label' => 'Přídán'
            ))
            ;
    }

    protected function configureListFields(ListMapper $listMapper): void
    {
        $listMapper
            ->add('added',null, array(
                'label' => 'Přídán'
            ))
            ->add('fullName', null, array(
                'label' => 'Jméno'
            ))
            ->add('email', null, array(
                'label' => 'Email'
            ))
            ->add('phoneNumber', null, array(
                'label' => 'Telefon'
            ))
            ->add('message', null, array(
                'label' => 'Zpráva'
            ))
            ->add('getStatusText', null, array(
                'label' => 'Stav'
            ))
            ->add(ListMapper::NAME_ACTIONS, null, [
                'label' => 'Akce',
                'actions' => [
                    'show' => [],
                    'edit' => [],
                    'delete' => [],
                ],
            ]);
    }

    protected function configureFormFields(FormMapper $formMapper): void
    {
        $formMapper
            ->add('fullName', null, array(
                'label' => 'Jméno'
            ))
            ->add('email', null, array(
                'label' => 'Email'
            ))
            ->add('phoneNumber', null, array(
                'label' => 'Telefon'
            ))
            ->add('message', null, array(
                'label' => 'Zpráva'
            ))
            ->add('status', ChoiceType::class, array(
              'label' => 'Status',
              'choices' => array(
                'created' => QuestionStatus::CREATED,
                'done'    => QuestionStatus::DONE,
              )
            ))
            ;
    }

    protected function configureShowFields(ShowMapper $showMapper): void
    {
        $showMapper
            ->add('added',null, array(
                'label' => 'Přídán'
            ))
            ->add('fullName', null, array(
                'label' => 'Jméno'
            ))
            ->add('email', null, array(
                'label' => 'Email'
            ))
            ->add('phoneNumber', null, array(
                'label' => 'Telefon'
            ))
            ->add('message', null, array(
                'label' => 'Zpráva'
            ))
            ->add('getStatusText', null, array(
                'label' => 'Stav'
            ))
            ;
    }
}
