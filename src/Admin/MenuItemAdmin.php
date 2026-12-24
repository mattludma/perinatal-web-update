<?php

declare(strict_types=1);

namespace App\Admin;

use App\Entity\Menu;
use App\Entity\MenuItem;
use App\Form\Item\TranslatableProperty;
use App\Form\Menu\MenuItemType;
use Sonata\AdminBundle\Admin\AbstractAdmin;
use Sonata\AdminBundle\Datagrid\DatagridInterface;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Sonata\AdminBundle\Datagrid\ProxyQueryInterface;
use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Form\Type\CollectionType;
use Sonata\AdminBundle\Route\RouteCollectionInterface;
use Sonata\AdminBundle\Show\ShowMapper;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;

final class MenuItemAdmin extends AbstractAdmin
{
  /** @var string */
  private $defaultLocale;
  /** @var array */
  private $appLocales;

  protected function configureDefaultSortValues(array &$sortValues): void
  {
    $sortValues[DatagridInterface::PAGE] = 1;
    $sortValues[DatagridInterface::PER_PAGE] = 32;
    $sortValues[DatagridInterface::SORT_ORDER] = 'ASC';
    $sortValues[DatagridInterface::SORT_BY] = 'position';
  }

  /**
   * MenuItemAdmin constructor.
   */
  public function __construct(string $defaultLocale = 'cs', string $appLocales = 'cs')
  {
    parent::__construct();

    $this->defaultLocale = $defaultLocale;
    $this->appLocales = explode('|', $appLocales);
  }


  protected function configureQuery(ProxyQueryInterface $query): ProxyQueryInterface
  {
    $query = parent::configureQuery($query);

    $query->andWhere(
      "{$query->getRootAliases()[0]}.parent is null"
    );

    return $query;
  }

  protected function preUpdate(object $object): void
  {
    if ($object instanceof MenuItem) {
      /** @var MenuItem $subMenuItem */
      foreach ($object->getChildren() as $subMenuItem) {
        $subMenuItem->setMenu($object->getMenu());
      }

      $object->updateOriginalProperties($this->defaultLocale);
    }
  }

  protected function configureRoutes(RouteCollectionInterface $collection): void
  {
    if ($this->isChild()) {
      $collection->remove('export');
      return;
    }
    // This is the route configuration as a parent
    $collection->clear();
  }

  protected function configureDatagridFilters(DatagridMapper $datagridMapper): void
  {
  }

  protected function configureListFields(ListMapper $listMapper): void
  {
    $listMapper
      ->add('name', null, array(
        'label' => 'Jméno'
      ))
      ->add('position', null, array(
        'label' => 'Pozice (čim vyšší tím níže)'
      ))
      ->add(ListMapper::NAME_ACTIONS, null, [
        'label'   => 'Akce',
        'actions' => [
          'edit'   => [],
          'delete' => [],
        ],
      ]);
  }

  protected function configureFormFields(FormMapper $formMapper): void
  {
    $formMapper
      ->add('nameTranslated', TranslatableProperty::class, array(
        'label' => 'Jméno'
      ))
      ->add('type', ChoiceType::class, array(
        'label'   => 'Typ',
        'choices' => array(
          'Odkaz na stránku (Vyber stránku v listu)' => MenuItem::TYPE_PAGE,
          'Odkaz pryč (Vyplň odkaz)'                 => MenuItem::TYPE_OUTSIDE
        )
      ))
      ->add('openInTargetBlank', null, array(
        'required' => false,
        'label'    => 'Oteřít v nové záložce'
      ))
      ->add('targetHrefTranslated', TranslatableProperty::class, array(
        'label'      => 'Odkaz pryč (včetně http/https), musí být vybráno v typu Odkaz pryč, jinak nezáleží',
        'required'   => false,
        'empty_data' => ''
      ))
      ->add('targetPage', null, array(
        'label' => 'Cílová stránka (V případě Odkazu pryč nezáleží na vybrané variantě)'
      ))
      ->add('position', IntegerType::class, array(
        'label' => 'Pozice v rámci menu'
      ))
      ->add('children', CollectionType::class, array(
        'entry_type'   => MenuItemType::class,
        'label'        => 'Pododkazy',
        'allow_add'    => true,
        'allow_delete' => true,
        'by_reference' => false,
      ));
  }

  protected function configureShowFields(ShowMapper $showMapper): void
  {
  }
}
