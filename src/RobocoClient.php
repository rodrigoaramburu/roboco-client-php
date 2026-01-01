<?php 

declare(strict_types=1);

namespace RobocoPHPClient;

class RobocoClient{

	private string $host;
	private int $port;
	private $socket = null;

	public function __construct(string $username, string $host = 'localhost', int $port = 9999){
		$this->host = $host;
		$this->port = $port;
		
		$this->socket = socket_create(AF_INET, SOCK_STREAM, 0);
		socket_connect($this->socket, $this->host, $this->port);
		
		
		$this->sendRawCommand(
			new RobocoRequest(Target::SYSTEM, 'SETUSERNAME', $username)
		);
		

	}
	
	public function sendRawCommand(RobocoRequest $request): RobocoResponse 
	{
		
		socket_write($this->socket, $request->toJson() . "\n");
		$responseText = socket_read($this->socket, 1024);

		$response = json_decode($responseText, true);
		if($response['status'] !== 'SUCCESS'){
			throw new RobocoClientException($response['message']);
			socket_close($this->socket);
		}
		return new RobocoResponse(
			ResponseStatus::from($response['status']), 
			$response['code'], 
			$response['message']
		);
	}

    public function roboMove(): RobocoResponse
    {
       	return $this->sendRawCommand(
			new RobocoRequest(Target::ROBO, 'MOVE')
		);
    }

    public function roboTurnLeft(): RobocoResponse
    {
       	return $this->sendRawCommand(
			new RobocoRequest(Target::ROBO, 'TURN_LEFT')
		);
    }

    public function roboTurnRight(): RobocoResponse
    {
    	return $this->sendRawCommand(
			new RobocoRequest(Target::ROBO, 'TURN_RIGHT')
		);
    }
		
	public function disconnect(): void
	{
		$this->sendRawCommand(
			new RobocoRequest(Target::SYSTEM, 'DISCONNECT')
		);
		socket_close($this->socket);
	}

	public function isFinish(): bool
	{
		$response = $this->sendRawCommand(
			new RobocoRequest(Target::SYSTEM, 'IS_FINISH')
		);
		return $response->status() === ResponseStatus::SUCCESS 
				&& $response->code() === 'LEVEL.FINISHED';
	}
		
}