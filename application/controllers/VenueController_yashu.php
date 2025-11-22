<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VenueController extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Venue_model');
    }

    public function index() {
        $data['venues'] = $this->Venue_model->get_all_venues();
        $this->load->view('venue/index', $data);
    }

    public function save_venue_old() {
        $postData = json_decode($this->input->raw_input_stream, true);

        if (!$postData) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid data received']);
            return;
        }

        $venue_id = $this->Venue_model->saveVenue($postData);

        if ($venue_id) {
            echo json_encode(['status' => 'success', 'message' => 'Venue saved successfully', 'venue_id' => $venue_id]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to save venue']);
        }
    }
//     public function save_venue() {
//     $postData = $this->input->post();

//     if (!$postData) {
//         echo json_encode(['status' => 'error', 'message' => 'Invalid data received']);
//         return;
//     }

//     $venue_id = $this->Venue_model->saveVenue($postData);

//     if ($venue_id) {
//         echo json_encode(['status' => 'success', 'message' => 'Venue saved successfully', 'venue_id' => $venue_id]);
//     } else {
//         echo json_encode(['status' => 'error', 'message' => 'Failed to save venue']);
//     }
// }


public function save_venue() {
    // Allow CORS for testing (optional; remove/secure in production)
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');

    // If preflight
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        exit;
    }

    // Try to get form-data first
    $postData = $this->input->post();

    // If empty, try raw JSON body
    if (empty($postData)) {
        $raw = trim($this->input->raw_input_stream);
        if (!empty($raw)) {
            $decoded = json_decode($raw, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $postData = $decoded;
            }
        }
    }

    // If still empty, return helpful error (so we know what's missing)
    if (!$postData || !is_array($postData) || count($postData) === 0) {
        // Optional: log raw input for debugging
        log_message('error', 'save_venue - no post data. Raw input: ' . $this->input->raw_input_stream);
        echo json_encode(['status' => 'error', 'message' => 'Invalid data received - no POST data. Check content-type and request body.']);
        return;
    }

    // Basic validation (example: require venue_name)
    if (empty($postData['venue_name'])) {
        echo json_encode(['status' => 'error', 'message' => 'venue_name is required.']);
        return;
    }

    // Call model
    $venue_id = $this->Venue_model->saveVenue($postData);

    if ($venue_id) {
        echo json_encode(['status' => 'success', 'message' => 'Venue saved successfully', 'venue_id' => $venue_id]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to save venue']);
    }
}


    public function getAllVenues()
{
    $this->load->model('Venue_model');
    $venues = $this->Venue_model->getAllVenues();

    echo json_encode([
        'status' => 'success',
        'data' => $venues
    ]);
}
public function deleteVenue($id)
{
    $this->load->model('Venue_model');
    
    // Try deleting
    $deleted = $this->Venue_model->deleteVenue($id);

    if ($deleted) {
        echo json_encode(['status' => 'success', 'message' => 'Venue deleted successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to delete venue.']);
    }
}
public function get($id)
{
    $this->load->model('Venue_model');
    $venue = $this->Venue_model->getVenueById($id);

    if ($venue) {
        echo json_encode(['status' => 'success', 'data' => $venue]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Venue not found']);
    }
}

}
