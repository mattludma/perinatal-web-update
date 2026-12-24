<?php

declare(strict_types=1);

namespace App\Admin;

use App\Entity\Component;
use App\Form\AdminComponentDataType;
use App\Service\ComponentManager;
use Sonata\AdminBundle\Admin\AbstractAdmin;
use Sonata\AdminBundle\Datagrid\DatagridInterface;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Sonata\AdminBundle\Datagrid\ProxyQueryInterface;
use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Route\RouteCollectionInterface;
use Sonata\AdminBundle\Show\ShowMapper;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;

final class CommonComponentAdmin extends AbstractAdmin
{
    const LABELS = array(
        'enabled' => 'Zobrazit',
        'position' => 'Pořadí',
        'group' => 'Skupina',
        'type' => 'Název bloku',
        'data' => 'Data bloku',
        'action' =>'Akce'
    );

    protected function configureDefaultSortValues(array &$sortValues): void
    {
        $sortValues[DatagridInterface::PAGE] = 1;
        $sortValues[DatagridInterface::PER_PAGE] = 32;
        $sortValues[DatagridInterface::SORT_ORDER] = 'ASC';
        $sortValues[DatagridInterface::SORT_BY] = 'position';
    }

    private $componentManager;

    public function __construct(ComponentManager $componentManager)
    {
        parent::__construct();

        $this->componentManager = $componentManager;
    }

    protected function configureQuery(ProxyQueryInterface $query): ProxyQueryInterface
    {
        $query = parent::configureQuery($query);

        $query->andWhere(
            "{$query->getRootAliases()[0]}.page is null"
        );

        return $query;
    }


    protected function configureDatagridFilters(DatagridMapper $datagridMapper): void
    {
    }

    protected function configureRoutes(RouteCollectionInterface $collection): void
    {
        $collection->remove('create');
        $collection->remove('delete');
        $collection->remove('export');
    }

    protected function configureListFields(ListMapper $listMapper): void
    {
        $listMapper
            ->add('adminDescription', null, [
                'label' => 'Popis'
            ])
            ->add('dataHumanDescription', 'text', [
                'label' => self::LABELS['data'],
                'template' => 'admin/custom.html.twig'
            ])
            ->add(ListMapper::NAME_ACTIONS, null, [
                'actions' => [
                    'edit' => [],
                ],
                'label' => 'Akce'
            ]);
    }

    protected function configureFormFields(FormMapper $formMapper): void
    {
        $formMapper
            ->add('data', AdminComponentDataType::class, array(
                'label' => 'Obsah datové komponenty',
                'data_class' => null,
                'component' => $this->getSubject()
            ))
        ;
    }

    protected function configureShowFields(ShowMapper $showMapper): void
    {
    }

    protected function preUpdate(object $component): void
    {
        // just to be sure lol
        if($component instanceof Component)
        {
            $this->handleSaving($component);
        }
    }

    protected function prePersist(object $component): void
    {
        // just to be sure lol
        if($component instanceof Component)
        {
            $this->handleSaving($component);
        }
    }

    public function handleSaving(Component $component)
    {
//        $componentManager = $this->getConfigurationPool()->getContainer()->get(ComponentManager::class);
        $this->componentManager->getComponentSettings($component)->handleSaving($component);
    }
}
