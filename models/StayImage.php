<?php
require_once __DIR__ . '/Model.php';
class StayImage extends Model
{
    public function add($stayId, $path, $caption = null)
    {
        $row=$this->db->fetchOne("SELECT MAX(sort_order) AS last_order FROM stay_images WHERE stay_id=?",'i',array($stayId));
        $order=($row && $row['last_order']!==null)?(int)$row['last_order']+1:1;
        return $this->db->execute("INSERT INTO stay_images (stay_id, image_path, caption, sort_order) VALUES (?, ?, ?, ?)",'issi',array($stayId,$path,$caption,$order));
    }
    public function getByStay($stayId)
    {
        return $this->db->fetchAll("SELECT * FROM stay_images WHERE stay_id=? ORDER BY sort_order",'i',array($stayId));
    }
    public function remove($id, $hostProfileId)
    {
        $image=$this->db->fetchOne("SELECT si.* FROM stay_images si JOIN stays s ON si.stay_id=s.id WHERE si.id=? AND s.host_profile_id=?",'ii',array($id,$hostProfileId));
        if(!$image) return false;
        $deleted=$this->db->execute("DELETE FROM stay_images WHERE id=?",'i',array($id));
        if($deleted && file_exists(__DIR__.'/../'.$image['image_path'])) unlink(__DIR__.'/../'.$image['image_path']);

        return $deleted;
    }
}
