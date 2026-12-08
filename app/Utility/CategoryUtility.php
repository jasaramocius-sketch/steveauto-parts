<?php

namespace App\Utility;

use App\Models\Category;

class CategoryUtility
{
    /* $with_trashed is kept for API compatibility; the Category model has no
       SoftDeletes trait, so there are never trashed rows and a normal query suffices. */
    public static function get_immediate_children($id, $with_trashed = false, $as_array = false)
    {
        $query = Category::where('parent_id', $id)->orderBy('name', 'asc');

        $children = $query->get();
        $children = $as_array && !is_null($children) ? $children->toArray() : $children;

        return $children;
    }

    public static function get_immediate_children_ids($id, $with_trashed = false)
    {

        $children = CategoryUtility::get_immediate_children($id, $with_trashed, true);

        return !empty($children) ? array_column($children, 'id') : array();
    }

    public static function get_immediate_children_count($id, $with_trashed = false)
    {
        return Category::where('parent_id', $id)->count();
    }

    /*when with trashed is true id will get even the deleted items*/
    public static function flat_children($id, $with_trashed = false, $container = array())
    {
        $children = CategoryUtility::get_immediate_children($id, $with_trashed, true);

        if (!empty($children)) {
            foreach ($children as $child) {

                $container[] = $child;
                $container = CategoryUtility::flat_children($child['id'], $with_trashed, $container);
            }
        }

        return $container;
    }

    /*when with trashed is true id will get even the deleted items*/
    public static function children_ids($id, $with_trashed = false)
    {
        $children = CategoryUtility::flat_children($id, $with_trashed);

        return !empty($children) ? array_column($children, 'id') : array();
    }

    public static function move_children_to_parent($id)
    {
        $children_ids = CategoryUtility::get_immediate_children_ids($id, true);

        $category = Category::where('id', $id)->first();

        CategoryUtility::move_level_up($id);

        Category::whereIn('id', $children_ids)->update(['parent_id' => $category->parent_id]);
    }

    public static function create_initial_category($key)
    {
		return true;
    }

    public static function move_level_up($id)
    {
        $childIds = CategoryUtility::get_immediate_children_ids($id, true);
        if (count($childIds) > 0) {
            foreach ($childIds as $value) {
                $category = Category::find($value);
                $category->level -= 1;
                $category->save();
                return CategoryUtility::move_level_up($value);
            }
        }
    }

    public static function move_level_down($id)
    {
        $childIds = CategoryUtility::get_immediate_children_ids($id, true);
        if (count($childIds) > 0) {
            foreach ($childIds as $value) {
                $category = Category::find($value);
                $category->level += 1;
                $category->save();
                return CategoryUtility::move_level_down($value);
            }
        }
    }

    /**
     * Returns the correct column + IDs to use when filtering products by category.
     *
     * Three cases:
     *  - TOP LEVEL   (parent_id == 0)  → filter on `category_id`    with self + all descendants
     *  - MID LEVEL   (has children)    → filter on both `category_id` and `sub_category_id`
     *                                    with self + all descendants
     *  - LEAF        (no children)     → filter on `sub_category_id` with just this ID
     *
     * Return shape:
     *   [
     *     'type' => 'top' | 'mid' | 'leaf',
     *     'ids'  => int[],
     *   ]
     */
    public static function get_ids_for_product_filter($category_id)
    {
        $category = Category::find($category_id);

        if (is_null($category)) {
            return ['type' => 'leaf', 'ids' => [$category_id]];
        }

        // ── TOP LEVEL ──────────────────────────────────────────────────────────
        if ((int) $category->parent_id === 0) {
            $ids   = CategoryUtility::children_ids($category_id);
            $ids[] = (int) $category_id;

            return ['type' => 'top', 'ids' => $ids];
        }

        // ── MID or LEAF ────────────────────────────────────────────────────────
        $childIds = CategoryUtility::get_immediate_children_ids($category_id);

        if (count($childIds) > 0) {
            // Mid-level: has at least one child — collect all descendants too
            $ids   = CategoryUtility::children_ids($category_id);
            $ids[] = (int) $category_id;

            return ['type' => 'mid', 'ids' => $ids];
        }

        // Leaf: no children at all
        return ['type' => 'leaf', 'ids' => [(int) $category_id]];
    }

    public static function delete_category($id)
    {
        $category = Category::where('id', $id)->first();
        if (!is_null($category)) {
            CategoryUtility::move_children_to_parent($category->id);
            $category->delete();
        }
    }
}
