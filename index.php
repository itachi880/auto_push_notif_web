<?php
require 'vendor/autoload.php';


use Minishlink\WebPush\WebPush;
use Minishlink\WebPush\Subscription;
class PDOWithExpantion extends PDO
{
    static private $pdo=null;
    static public $publicKey = 'YOUR_VAPID_PUBLIC_KEY';
    static public $privateKey = 'YOUR_VAPID_PRIVATE_KEY';
    static public $email="";
    static private $webPush =null;
    public function __construct($dsn, $username = null, $password = null, $options = [])
    {
        self::$webPush=new WebPush([
        'VAPID' => [
            'subject' => 'mailto:'. PDOWithExpantion::$email,
            'publicKey' => PDOWithExpantion::$publicKey,
            'privateKey' => PDOWithExpantion::$privateKey,
        ],
    ]);
        self::$pdo=new PDO('sqlite:' . __DIR__ . '/notif_system.db');
        parent::__construct($dsn, $username, $password, $options);
        // Enable exceptions by default
        $this->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        //!init db for subs
        
        PDOWithExpantion::$pdo->exec("
                CREATE TABLE IF NOT EXISTS subs (
                id_uni INTEGER PRIMARY KEY AUTOINCREMENT ,
                id INTEGER  ,
                details TEXT DEFAULT ''
            );
        ");
    }

 public function query( string $query, ?int $fetchMode = null, mixed ...$fetchModeArgs)
    {
        echo "Executing query: $query\n";

        // Only detect insert
        if (stripos(trim($query), 'insert') === 0) {
            echo "[Detected INSERT query]\n";
            // You can call your handler here if needed
            
            $this->StartNotification(
                                    '{
                                                "title":"hello test",
                                                "body":"hello notif back end"
                                            }'
                                    );
        }

        return parent::query($query, $fetchMode, ...$fetchModeArgs);
    }

    public function prepare($statement, $options = [])
    {
        echo "Preparing statement: $statement\n";

        // Only detect insert
        if (stripos(trim($statement), 'insert') === 0) {
            echo "[Detected INSERT in prepared statement]\n";
            // You can handle later in execute()
        }

        return parent::prepare($statement, $options);
    }
 
    public function subscribeToNotification($userData,$id){
       $stmt = PDOWithExpantion::$pdo->prepare("INSERT  INTO subs (id, details) VALUES (:id, :details)");
       $stmt->execute([
            ':id' => $id,
            ':details' => json_encode($userData)
        ]);

    }
    public function StartNotification($data){
  
      
      $usersToNotify=  PDOWithExpantion::$pdo->query("SELECT * FROM subs");
        foreach ($usersToNotify as $user) {

            $subscription = Subscription::create(json_decode($user['details'],true));
            $result = PDOWithExpantion::$webPush->sendOneNotification($subscription, $data);

            // Check result
            if ($result->isSuccess()) {
                echo "Notification sent successfully!";
            } else {
                echo "Failed to send notification: " . $result->getReason();
            }
        }
    }
}
