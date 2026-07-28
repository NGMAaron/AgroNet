<?php

class CatalogueController
{
    public function categories()
    {
        $rows = Database::connection()->query('SELECT id, nom, slug, parent_id, image_url FROM categories WHERE est_actif = 1 ORDER BY ordre, nom')->fetchAll();
        Response::success($rows);
    }

    public function products($query)
    {
        $page = max(1, isset($query['page']) ? (int) $query['page'] : 1);
        $perPage = min(50, max(1, isset($query['par_page']) ? (int) $query['par_page'] : 12));
        $filters = array('p.est_actif = 1');
        $params = array();
        if (!empty($query['q'])) {
            $filters[] = '(p.nom LIKE :q OR p.description_courte LIKE :q)';
            $params[':q'] = '%' . trim($query['q']) . '%';
        }
        if (!empty($query['categorie_id'])) {
            $filters[] = 'p.categorie_id = :categorie_id';
            $params[':categorie_id'] = (int) $query['categorie_id'];
        }
        if (isset($query['prix_min']) && $query['prix_min'] !== '') {
            $filters[] = 'p.prix >= :prix_min';
            $params[':prix_min'] = (float) $query['prix_min'];
        }
        if (isset($query['prix_max']) && $query['prix_max'] !== '') {
            $filters[] = 'p.prix <= :prix_max';
            $params[':prix_max'] = (float) $query['prix_max'];
        }
        $where = implode(' AND ', $filters);
        $db = Database::connection();
        $count = $db->prepare('SELECT COUNT(*) FROM produits p WHERE ' . $where);
        $count->execute($params);
        $total = (int) $count->fetchColumn();

        $sql = 'SELECT p.id, p.nom, p.slug, p.description_courte, p.prix, p.prix_ancien, p.unite, p.stock, p.region_origine, p.note_moyenne, p.est_en_vedette, c.nom AS categorie, b.nom AS boutique, b.est_verifie AS vendeur_verifie FROM produits p JOIN categories c ON c.id = p.categorie_id JOIN boutiques b ON b.id = p.boutique_id WHERE ' . $where . ' ORDER BY p.est_en_vedette DESC, p.created_at DESC LIMIT :limit OFFSET :offset';
        $stmt = $db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', ($page - 1) * $perPage, PDO::PARAM_INT);
        $stmt->execute();
        Response::success(array('items' => $stmt->fetchAll(), 'pagination' => array('page' => $page, 'par_page' => $perPage, 'total' => $total, 'pages' => (int) ceil($total / $perPage))));
    }
}
