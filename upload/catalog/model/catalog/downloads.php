<?php

class ModelCatalogDownloads extends Model {

    public function getDownloads($data = array()) {
        $sql = "SELECT d.*,dd.* FROM " . DB_PREFIX . "cdownload d LEFT JOIN " . DB_PREFIX . "cdownload_description dd on (dd.download_id=d.download_id)";

        if (isset($data['start']) || isset($data['limit'])) {
            if ($data['start'] < 0) {
                $data['start'] = 0;
            }

            if ($data['limit'] < 1) {
                $data['limit'] = 20;
            }

            $sql .= " LIMIT " . (int) $data['start'] . "," . (int) $data['limit'];
        }

        $query = $this->db->query($sql);

        return $query->rows;
    }

    public function getTotalDownloads($data = array()) {
        $sql = "SELECT COUNT(*) AS total FROM " . DB_PREFIX . "cdownload ";
        $query = $this->db->query($sql);
        return $query->row['total'];
    }

    public function getDownloadUpdated($id) {
        $download_data = array();
        $sql = "SELECT * FROM  " . DB_PREFIX . "cdownload d " 
                 . "WHERE d.download_id = '" . (int) $id . "'";
         
        $download_query = $this->db->query($sql);

        foreach ($download_query->rows as $download) {
            $download_data[] = array(
                'download_id' => $download['download_id'],
                'name' => $download['name'],
                'mask' => $download['mask']
            );
        }
        return $download_query->row;
    }
    public function addDownlodRequest($data= array()) { 
        $table_downloader= DB_PREFIX . "downloader";
     
        $this->db->query("Insert into {$table_downloader} set email='{$data['email']}',phone='{$data['phone']}',company='{$data['company']}',download_id='{$data['download_id']}'");
    }
}
