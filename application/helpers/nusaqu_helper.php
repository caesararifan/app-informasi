<?php

// function is_logged_in()

// {

//     $ci = get_instance();

//     if ($ci->session->userdata('no_auth') == null) {

//             $ci->session->set_flashdata('message', '<div class="alert alert-success" role="alert"> Silahkan Login</div>');
// 			redirect('auth/bisnis');

//     } else {

//         $role_id = $ci->session->userdata('role_id');
//         $menu = $ci->uri->segment(2);

//         $ci->db->select('*');
// 		$ci->db->from('mitrabisnis_sub_menu');
// 		$ci->db->like('url',$menu);
// 		$query22 = $ci->db->get()->row_array();
//         $menu_id = $query22['menu_id'];

//         $userAccess = $ci->db->get_where('mitrabisnis_access_menu', [

//             'role_id' => $role_id, 
//             'menu_id' => $menu_id

//         ]);

//         if ($userAccess->num_rows() < 1 ) {
            
//             redirect('auth/blocked');

//         }

//     }
// }


function check_akses($role_id, $menu_id) {

    $ci = get_instance();

    $ci->db->where('role_id', $role_id);
    $ci->db->where('menu_id', $menu_id);
    $result = $ci->db->get('mitrabisnis_access_menu');

    if ($result->num_rows() > 0) {
        
        return "checked='checked'";

    }

}


?>