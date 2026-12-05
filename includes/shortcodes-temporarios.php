<?php
defined('ABSPATH') || exit;

function fix_ea_request($endpoint,$method = 'GET',$data = []) {
    $url = trailingslashit(EA_API_URL)
         . ltrim($endpoint, '/');

    $method = strtoupper($method);

    $args = [
        'method'  => $method,
        'timeout' => 30,
        'headers' => [
            'Authorization' => 'Bearer ' . EA_API_TOKEN,
            'Content-Type'  => 'application/json',
            'Accept'        => 'application/json'
        ]
    ];

    if ($method === 'GET' && !empty($data)) {
        $url = add_query_arg($data, $url);
    } elseif (!empty($data)) {
        $args['body'] = wp_json_encode($data);
    }

    $response = wp_remote_request($url, $args);

    if (is_wp_error($response)) {
        return $response;
    }

    $status = wp_remote_retrieve_response_code($response);
    $body = wp_remote_retrieve_body($response);

    if ($status < 200 || $status >= 300) {
        return new WP_Error(
            'ea_api_error',
            'Falha na comunicação com Easy!Appointments',
            ['status' => $status]
        );
    }

    return json_decode($body, true);
}


add_shortcode("fix_agenda_consultar_disponibilidade", "fix_agenda_consultar_disponibilidade");
function fix_agenda_consultar_disponibilidade($atts, $content = null){
	$hours = fix_ea_request('availabilities', 'GET', [
    	'providerId' => 2,
    	'serviceId'  => 2,
    	'date'       => '2026-12-05'
	]);
	ob_start();

	echo '<pre>';
	print_r($hours);
	echo '</pre>';

	return ob_get_clean();
}


add_shortcode("fix_agenda_consultar_profissionais", "fix_agenda_consultar_profissionais");
function fix_agenda_consultar_profissionais($atts, $content = null){
	$providers = fix_ea_request('providers');
	ob_start();
		// echo "<pre>";
		// print_r( $providers );
		// echo "</pre>";

		echo '<table border=1>';
		echo '<tr>';
		foreach ($providers[0] as $key => $col) {
			echo "<td>".$key."</td>";
		}
		echo '</tr>';

		foreach ($providers as $key => $provider) {
		// 	echo "<pre>";
		// 	print_r( $provider );
		// 	echo "</pre>";
			echo '<tr>';
			foreach ($provider as $key => $col) {

				if (is_array($col)) {
					$col_json = json_encode($col);

/*
retornou:

{
	"username":"javespiscinas",
	"notifications":true,
	"calendarView":"default",
	"googleSync":false,
	"googleToken":null,
	"googleCalendar":null,
	"caldavSync":false,
	"caldavUrl":null,
	"caldavUsername":null,
	"caldavPassword":null,
	"syncFutureDays":90,
	"syncPastDays":30,
	"workingPlan":{
		"sunday":{
			"start":"07:00","end":"19:00",
			"breaks":[]
		},
		"monday":{
			"start":"07:00",
			"end":"19:00",
			"breaks":[]
		},
		"tuesday":{
			"start":"07:00",
			"end":"19:00",
			"breaks":[]
		},
		"wednesday":{
			"start":"07:00",
			"end":"19:00",
			"breaks":[]
		},
		"thursday":{
			"start":"07:00",
			"end":"19:00",
			"breaks":[]
		},
		"friday":{
			"start":"07:00",
			"end":"19:00",
			"breaks":[]
		},
		"saturday":{
			"start":"07:00",
			"end":"19:00",
			"breaks":[]
		}
	},
	"workingPlanExceptions":[]
}
					*/
					echo "<td>".$col_json."</td>";
				} else {
					echo "<td>".$col."</td>";	
				}
				
			}
			echo '</tr>';
		}

		echo '</table>';


	return ob_get_clean();
}

add_shortcode("fix_agenda_consultar_servicos", "fix_agenda_consultar_servicos");
function fix_agenda_consultar_servicos($atts, $content = null){
	$services = fix_ea_request('services');
	ob_start();

	echo '<table border=1>';
	echo '<tr>';
	foreach ($services[0] as $key => $col) {
		echo '<th>'.$key.'</th>';
	}
	echo '</tr>';
	

	foreach ($services as $key => $service) {
	// 	echo "<pre>";
	// 	print_r( $service );
	// 	echo "</pre>";
		echo '<tr>';
		foreach ($service as $key => $col) {
			echo '<td>';
			echo $col;
			echo '</td>';
		}
		echo '</tr>';
	}
	
	echo '</table>';

	// print_r( $services );

	return ob_get_clean();
}
