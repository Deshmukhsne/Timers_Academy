<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Permission_model extends CI_Model {

    public function get_venues_with_permissions()
    {
        $venues = $this->db->select('id, venue_name, location')->get('venues')->result_array();

        $perms = $this->db
            ->select('venue_id, module')
            ->get('permissions')
            ->result_array();

        $map = [];
        foreach ($perms as $p) {
            $map[$p['venue_id']][$p['module']] = true;
        }

        foreach ($venues as &$v) {
            $v['permissions'] = $map[$v['id']] ?? [];
        }

        return $venues;
    }

    public function save_permissions($venue_id, $modules)
    {
        $this->db->trans_start();
        $this->db->where('venue_id', $venue_id)->delete('permissions');

        if (!empty($modules)) {
            $batch = [];
            foreach ($modules as $module => $enabled) {
                if ($enabled == '1') {
                    $batch[] = ['venue_id' => $venue_id, 'module' => $module];
                }
            }
            if (!empty($batch)) {
                $this->db->insert_batch('permissions', $batch);
            }
        }

        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function get_permissions_for_venue($venue_id)
    {
        // return $this->db
        //     ->select('module')
        //     ->where('venue_id', $venue_id)
        //     ->get('permissions')
        //     ->result_array();


        return $this->db
        ->select('module')
        ->where('venue_id', $venue_id)
        ->where('is_enabled', 1)
        ->get('permissions')
        ->result_array();
    }
}