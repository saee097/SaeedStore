<?php 
session_start();
/**
 * 
 */
class Customers
{
	
	private $con;

	function __construct()
	{
		include_once("Database.php");
		$db = new Database();
		$this->con = $db->connect();
	}

	public function getCustomers(){
		$query = $this->con->query("SELECT u.user_id, u.first_name, u.last_name, u.email, u.mobile, u.address1, u.address2, COUNT(o.order_id) AS order_count FROM user_info u LEFT JOIN orders o ON o.user_id = u.user_id GROUP BY u.user_id, u.first_name, u.last_name, u.email, u.mobile, u.address1, u.address2 ORDER BY u.user_id DESC");
		$ar = [];
		if (@$query->num_rows > 0) {
			while ($row = $query->fetch_assoc()) {
				$ar[] = $row;
			}
			return ['status'=> 202, 'message'=> $ar];
		}
		return ['status'=> 303, 'message'=> 'no customer data'];
	}

	public function updateCustomer($customerId, $firstName, $lastName, $email, $mobile, $address1, $address2){
		$duplicate = $this->con->prepare('SELECT user_id FROM user_info WHERE email = ? AND user_id <> ? LIMIT 1');
		$duplicate->bind_param('si', $email, $customerId);
		$duplicate->execute();
		$duplicate->store_result();
		if ($duplicate->num_rows > 0) {
			$duplicate->close();
			return ['status' => 303, 'message' => 'That email is already used by another customer.'];
		}
		$duplicate->close();

		$update = $this->con->prepare('UPDATE user_info SET first_name = ?, last_name = ?, email = ?, mobile = ?, address1 = ?, address2 = ? WHERE user_id = ?');
		$update->bind_param('ssssssi', $firstName, $lastName, $email, $mobile, $address1, $address2, $customerId);
		if (!$update->execute()) {
			$update->close();
			return ['status' => 303, 'message' => 'The customer could not be updated. Please try again.'];
		}
		$update->close();
		return ['status' => 202, 'message' => 'Customer details saved.'];
	}

	public function createCustomer($firstName, $lastName, $email, $password, $mobile, $address1, $address2){
		$duplicate = $this->con->prepare('SELECT user_id FROM user_info WHERE email = ? LIMIT 1');
		$duplicate->bind_param('s', $email);
		$duplicate->execute();
		$duplicate->store_result();
		if ($duplicate->num_rows > 0) {
			$duplicate->close();
			return ['status' => 303, 'message' => 'An account already exists for this email.'];
		}
		$duplicate->close();

		$passwordHash = password_hash($password, PASSWORD_DEFAULT);
		$insert = $this->con->prepare('INSERT INTO user_info (first_name, last_name, email, password, mobile, address1, address2) VALUES (?, ?, ?, ?, ?, ?, ?)');
		$insert->bind_param('sssssss', $firstName, $lastName, $email, $passwordHash, $mobile, $address1, $address2);
		if (!$insert->execute()) {
			$insert->close();
			return ['status' => 303, 'message' => 'The customer could not be created. Please try again.'];
		}
		$insert->close();
		return ['status' => 202, 'message' => 'Customer account created.'];
	}

	public function deleteCustomer($customerId){
		$orders = $this->con->prepare('SELECT order_id FROM orders WHERE user_id = ? LIMIT 1');
		$orders->bind_param('i', $customerId);
		$orders->execute();
		$orders->store_result();
		$hasOrders = $orders->num_rows > 0;
		$orders->close();
		if ($hasOrders) return ['status' => 303, 'message' => 'This customer has order history and cannot be deleted. Keep the account to preserve order records.'];

		$this->con->begin_transaction();
		$removeCart = $this->con->prepare('DELETE FROM cart WHERE user_id = ?');
		$removeCart->bind_param('i', $customerId);
		if (!$removeCart->execute()) {
			$removeCart->close();
			$this->con->rollback();
			return ['status' => 303, 'message' => 'The customer could not be deleted. Please try again.'];
		}
		$removeCart->close();

		$removeCustomer = $this->con->prepare('DELETE FROM user_info WHERE user_id = ?');
		$removeCustomer->bind_param('i', $customerId);
		if (!$removeCustomer->execute() || $removeCustomer->affected_rows !== 1) {
			$removeCustomer->close();
			$this->con->rollback();
			return ['status' => 303, 'message' => 'Customer not found or could not be deleted.'];
		}
		$removeCustomer->close();
		if (!$this->con->commit()) {
			$this->con->rollback();
			return ['status' => 303, 'message' => 'The customer could not be deleted. Please try again.'];
		}
		return ['status' => 202, 'message' => 'Customer deleted.'];
	}


	public function getCustomersOrder(){
		$query = $this->con->query("SELECT o.order_id, o.product_id, o.qty, o.trx_id, o.p_status, p.product_title, p.product_image FROM orders o JOIN products p ON o.product_id = p.product_id");
		$ar = [];
		if (@$query->num_rows > 0) {
			while ($row = $query->fetch_assoc()) {
				$ar[] = $row;
			}
			return ['status'=> 202, 'message'=> $ar];
		}
		return ['status'=> 303, 'message'=> 'no orders yet'];
	}
	

}


/*$c = new Customers();
echo "<pre>";
print_r($c->getCustomers());
exit();*/

if (isset($_POST["GET_CUSTOMERS"])) {
	if (isset($_SESSION['admin_id'])) {
		$c = new Customers();
		echo json_encode($c->getCustomers());
		exit();
	}
}

if (isset($_POST['UPDATE_CUSTOMER'])) {
	if (!isset($_SESSION['admin_id'])) {
		http_response_code(403);
		echo json_encode(['status' => 303, 'message' => 'Please sign in as an admin.']);
		exit();
	}
	$customerId = filter_var($_POST['customer_id'] ?? null, FILTER_VALIDATE_INT);
	$firstName = trim((string)($_POST['first_name'] ?? ''));
	$lastName = trim((string)($_POST['last_name'] ?? ''));
	$email = trim((string)($_POST['email'] ?? ''));
	$mobile = trim((string)($_POST['mobile'] ?? ''));
	$address1 = trim((string)($_POST['address1'] ?? ''));
	$address2 = trim((string)($_POST['address2'] ?? ''));
	$csrfToken = (string)($_POST['csrf_token'] ?? '');
	if (empty($_SESSION['customer_edit_csrf']) || !hash_equals($_SESSION['customer_edit_csrf'], $csrfToken)) {
		$result = ['status' => 303, 'message' => 'Your edit form expired. Reload the page and try again.'];
	} elseif (!$customerId || $firstName === '' || $lastName === '' || strlen($firstName) > 100 || strlen($lastName) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 300 || !preg_match('/^[0-9]{10}$/', $mobile) || $address1 === '' || strlen($address1) > 300 || strlen($address2) > 11) {
		$result = ['status' => 303, 'message' => 'Check the customer details and try again.'];
	} else {
		$c = new Customers();
		$result = $c->updateCustomer($customerId, $firstName, $lastName, $email, $mobile, $address1, $address2);
	}
	echo json_encode($result, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
	exit();
}

if (isset($_POST['DELETE_CUSTOMER'])) {
	if (!isset($_SESSION['admin_id'])) {
		http_response_code(403);
		echo json_encode(['status' => 303, 'message' => 'Please sign in as an admin.']);
		exit();
	}
	$customerId = filter_var($_POST['customer_id'] ?? null, FILTER_VALIDATE_INT);
	$csrfToken = (string)($_POST['csrf_token'] ?? '');
	if (!$customerId || empty($_SESSION['customer_edit_csrf']) || !hash_equals($_SESSION['customer_edit_csrf'], $csrfToken)) {
		http_response_code(400);
		$result = ['status' => 303, 'message' => 'The delete request expired or the customer is invalid. Reload the page and try again.'];
	} else {
		$c = new Customers();
		$result = $c->deleteCustomer($customerId);
	}
	echo json_encode($result, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
	exit();
}

if (isset($_POST['CREATE_CUSTOMER'])) {
	if (!isset($_SESSION['admin_id'])) {
		http_response_code(403);
		echo json_encode(['status' => 303, 'message' => 'Please sign in as an admin.']);
		exit();
	}
	$firstName = trim((string)($_POST['first_name'] ?? ''));
	$lastName = trim((string)($_POST['last_name'] ?? ''));
	$email = trim((string)($_POST['email'] ?? ''));
	$password = (string)($_POST['password'] ?? '');
	$mobile = trim((string)($_POST['mobile'] ?? ''));
	$address1 = trim((string)($_POST['address1'] ?? ''));
	$address2 = trim((string)($_POST['address2'] ?? ''));
	$csrfToken = (string)($_POST['csrf_token'] ?? '');
	if (empty($_SESSION['customer_edit_csrf']) || !hash_equals($_SESSION['customer_edit_csrf'], $csrfToken)) {
		$result = ['status' => 303, 'message' => 'Your form expired. Reload the page and try again.'];
	} elseif ($firstName === '' || $lastName === '' || strlen($firstName) > 100 || strlen($lastName) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 300 || strlen($password) < 12 || strlen($password) > 300 || !preg_match('/^[0-9]{10}$/', $mobile) || $address1 === '' || strlen($address1) > 300 || strlen($address2) > 11) {
		$result = ['status' => 303, 'message' => 'Check the customer details. Use a password with at least 12 characters and a valid 10-digit mobile number.'];
	} else {
		$c = new Customers();
		$result = $c->createCustomer($firstName, $lastName, $email, $password, $mobile, $address1, $address2);
	}
	echo json_encode($result, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
	exit();
}

if (isset($_POST["GET_CUSTOMER_ORDERS"])) {
	if (isset($_SESSION['admin_id'])) {
		$c = new Customers();
		echo json_encode($c->getCustomersOrder());
		exit();
	}
}


?>
