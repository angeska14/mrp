var server = require('ws').Server;
var s = new server({ port: 9898 });

s.on('connection', function(ws) {
	ws.on('message', function(message) {
		s.clients.forEach(function e(client) {
			client.send(message);
		});
	});
});