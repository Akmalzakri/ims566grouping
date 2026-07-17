<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Categories Controller
 *
 * @property \App\Model\Table\CategoriesTable $Categories
 */
class CategoriesController extends AppController
{
    /**
     * Index method
     *
     * Display all categories with pagination.
     *
     * @return \Cake\Http\Response|null|void
     */
    public function index()
    {
        $query = $this->Categories
            ->find()
            ->orderBy([
                'Categories.category_name' => 'ASC'
            ]);

        $categories = $this->paginate(
            $query,
            [
                'limit' => 12
            ]
        );

        $this->set(compact(
            'categories'
        ));
    }

    /**
     * View method
     *
     * Display one category together with
     * all products under that category.
     *
     * @param string|null $id Category id.
     * @return \Cake\Http\Response|null|void
     */
    public function view($id = null)
    {
        $category = $this->Categories->get(
            $id,
            contain: [
                'Products'
            ]
        );

        $this->set(compact(
            'category'
        ));
    }

    /**
     * Add method
     *
     * Create a new category.
     *
     * @return \Cake\Http\Response|null|void
     */
    public function add()
    {
        $category = $this->Categories
            ->newEmptyEntity();

        if ($this->request->is('post')) {

            $category = $this->Categories
                ->patchEntity(
                    $category,
                    $this->request->getData()
                );

            if ($this->Categories->save($category)) {

                $this->Flash->success(
                    __('The category has been saved.')
                );

                return $this->redirect([
                    'action' => 'index'
                ]);
            }

            $this->Flash->error(
                __(
                    'The category could not be saved. Please, try again.'
                )
            );
        }

        $this->set(compact(
            'category'
        ));
    }

    /**
     * Edit method
     *
     * Update an existing category.
     *
     * @param string|null $id Category id.
     * @return \Cake\Http\Response|null|void
     */
    public function edit($id = null)
    {
        $category = $this->Categories->get(
            $id,
            contain: []
        );

        if (
            $this->request->is([
                'patch',
                'post',
                'put'
            ])
        ) {

            $category = $this->Categories
                ->patchEntity(
                    $category,
                    $this->request->getData()
                );

            if ($this->Categories->save($category)) {

                $this->Flash->success(
                    __('The category has been saved.')
                );

                return $this->redirect([
                    'action' => 'index'
                ]);
            }

            $this->Flash->error(
                __(
                    'The category could not be saved. Please, try again.'
                )
            );
        }

        $this->set(compact(
            'category'
        ));
    }

    /**
     * Delete method
     *
     * Delete an existing category.
     *
     * @param string|null $id Category id.
     * @return \Cake\Http\Response|null
     */
    public function delete($id = null)
    {
        $this->request->allowMethod([
            'post',
            'delete'
        ]);

        $category = $this->Categories->get($id);

        if ($this->Categories->delete($category)) {

            $this->Flash->success(
                __('The category has been deleted.')
            );

        } else {

            $this->Flash->error(
                __(
                    'The category could not be deleted. Please, try again.'
                )
            );
        }

        return $this->redirect([
            'action' => 'index'
        ]);
    }
}