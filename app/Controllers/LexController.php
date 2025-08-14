<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ActividadModel;
use App\Models\EventosModel;

class LexController extends BaseController
{

    public function index()
    {
        return view("lex/lista");
    }


    public function list()
    {
        $lengua_obj = new ActividadModel();
        $eventos_obj = new EventosModel();
        $datos = $eventos_obj->getreporte();
        $lenguas = $lengua_obj->getgrupos();
        $comps = $lengua_obj->getcomponentes();
        $mods = $lengua_obj->getmodulos();
        $horas = $lengua_obj->gethoras();
        $espacios = $lengua_obj->getespacios();
        $profesores = $lengua_obj->getprofe();

        return view("lex/lista", [
            "actividades" => $lenguas,
            "componentes" => $comps,
            "modulos"     => $mods,
            "horas"       => $horas,
            "espacios"    => $espacios,
            "profesores"  => $profesores,
            "datos"        => $datos,
            "evento"        => '',
        ]);
    }

    public function agregaract()
    { //parte en la que se van a agregar las actividades 
        $actividad_obj = new ActividadModel();

        $cve_modulo = $this->request->getVar("cve_modulo");
        $id_area = $this->request->getVar("id_area");
        $id_grupo = $this->request->getVar("id_grupo");
        $id_componente = $this->request->getVar("id_componente");
        $id_periodo = $this->request->getVar("id_periodo");
        $tipo = $this->request->getVar("tipo");

        $data = [

            "cve_modulo" => $cve_modulo,
            "id_area" => $id_area,
            "id_grupo" => $id_grupo,
            "id_componente" => $id_componente,
            "id_periodo" => $id_periodo,
            "tipo" => $tipo,

        ];
        //print_r($data);
        //exit();
        $actividad_obj->insert($data);


        $id_actividad = $actividad_obj->getInsertID();

        return redirect()->to(base_url("lenguas2/" . $id_actividad));
        //$prestadores = $prestador_obj->findAll();
        //echo "<pre>";
        //print_r($prestadores);
    }

    public function list2($id_actividad)
    {
        $lengua_obj = new ActividadModel();
        $eventos_obj = new EventosModel();

        

        $datos = $eventos_obj->getreporte();
        $lenguas = $lengua_obj->getgrupos();
        $comps = $lengua_obj->getcomponentes();
        $mods = $lengua_obj->getmodulos();
        $horas = $lengua_obj->gethoras();
        $espacios = $lengua_obj->getespacios();
        $profesores = $lengua_obj->getprofe();

        return view("lex/lista", [
            "actividades"   => $lenguas,
            "componentes"   => $comps,
            "modulos"       => $mods,
            "horas"         => $horas,
            "espacios"      => $espacios,
            "profesores"    => $profesores,
            "id_actividad"  => $id_actividad,
            "datos"        => $datos
        ]);
    }
    public function agregarevent()
    {
        $eventos_obj = new EventosModel();

        $id_actividad = $this->request->getVar("id_actividad");
        $rfc = $this->request->getVar("rfc");
        //insertar lunes
        $id_espacio_1 = $this->request->getVar("id_espacio_1");
        $dia_1 = $this->request->getVar("dia_1");
        $h_inicio_1 = $this->request->getVar("h_inicio_1");
        $h_termino_1 = $this->request->getVar("h_termino_1");
        $fecha_inicio = $this->request->getVar("fecha_inicio");
        $fecha_termino = $this->request->getVar("fecha_termino");

        if ($dia_1 == 1) {
        
            $data_1 = [
                "id_actividad"    => $id_actividad,
                "id_espacio"      => $id_espacio_1,
                "dia"             => $dia_1,
                "h_inicio"        => $h_inicio_1,
                "h_termino"       => $h_termino_1,
                "fecha_inicio"    => $fecha_inicio,
                "fecha_termino"   => $fecha_termino,
                "fecha_carga"     => date("Y-m-d"),

            ];

            $eventos_obj->insert($data_1);
            $id_evento = $eventos_obj->getInsertID();
            //crear metodo que inserte en la tabla profesores eventos 
            $eventos_obj->insertarfc($rfc, $id_evento);
        }
        //martes
        $post = $this->request->getPost(['id_espacio_2', 'dia_2', 'h_inicio_2', 'h_termino_2']);
        if ($post['dia_2'] == 2) {
            $data_2 = array(

                "id_actividad"    => $id_actividad,
                "id_espacio"    => $post['id_espacio_2'],
                "dia"           => $post['dia_2'],
                "h_inicio"      => $post['h_inicio_2'],
                "h_termino"     => $post['h_termino_2'],
                "fecha_inicio"    => $fecha_inicio,
                "fecha_termino"   => $fecha_termino,
                "fecha_carga"     => date("Y-m-d")

            );
            $eventos_obj->insert($data_2);
            $id_evento = $eventos_obj->getInsertID();
            $eventos_obj->insertarfc($rfc, $id_evento);
        }
        //miercoles
        $post = $this->request->getPost(['id_espacio_3', 'dia_3', 'h_inicio_3', 'h_termino_3']);
        if ($post['dia_3'] == 3) {
            $data_3 = array(

                "id_actividad"    => $id_actividad,
                "id_espacio"    => $post['id_espacio_3'],
                "dia"           => $post['dia_3'],
                "h_inicio"      => $post['h_inicio_3'],
                "h_termino"     => $post['h_termino_3'],
                "fecha_inicio"    => $fecha_inicio,
                "fecha_termino"   => $fecha_termino,
                "fecha_carga"     => date("Y-m-d")

            );
            $eventos_obj->insert($data_3);
            $id_evento = $eventos_obj->getInsertID();
            $eventos_obj->insertarfc($rfc, $id_evento);
        }
        //jueves
        $post = $this->request->getPost(['id_espacio_4', 'dia_4', 'h_inicio_4', 'h_termino_4']);
        if ($post['dia_4'] == 4) {
            $data_4 = array(

                "id_actividad"    => $id_actividad,
                "id_espacio"    => $post['id_espacio_4'],
                "dia"           => $post['dia_4'],
                "h_inicio"      => $post['h_inicio_4'],
                "h_termino"     => $post['h_termino_4'],
                "fecha_inicio"    => $fecha_inicio,
                "fecha_termino"   => $fecha_termino,
                "fecha_carga"     => date("Y-m-d")

            );
            $eventos_obj->insert($data_4);
            $id_evento = $eventos_obj->getInsertID();
            $eventos_obj->insertarfc($rfc, $id_evento);
        }
        //viernes
        $post = $this->request->getPost(['id_espacio_5', 'dia_5', 'h_inicio_5', 'h_termino_5']);
        if ($post['dia_5'] == 5) {
            $data_5 = array(

                "id_actividad"    => $id_actividad,
                "id_espacio"    => $post['id_espacio_5'],
                "dia"           => $post['dia_5'],
                "h_inicio"      => $post['h_inicio_5'],
                "h_termino"     => $post['h_termino_5'],
                "fecha_inicio"    => $fecha_inicio,
                "fecha_termino"   => $fecha_termino,
                "fecha_carga"     => date("Y-m-d")

            );
            $eventos_obj->insert($data_5);
            $id_evento = $eventos_obj->getInsertID();
            $eventos_obj->insertarfc($rfc, $id_evento);
        }
        //sabado
        $post = $this->request->getPost(['id_espacio_6', 'dia_6', 'h_inicio_6', 'h_termino_6']);
        if ($post['dia_6'] == 6) {
            $data_6 = array(

                "id_actividad"    => $id_actividad,
                "id_espacio"    => $post['id_espacio_6'],
                "dia"           => $post['dia_6'],
                "h_inicio"      => $post['h_inicio_6'],
                "h_termino"     => $post['h_termino_6'],
                "fecha_inicio"    => $fecha_inicio,
                "fecha_termino"   => $fecha_termino,
                "fecha_carga"     => date("Y-m-d")

            );
            $eventos_obj->insert($data_6);
            $id_evento = $eventos_obj->getInsertID();
            $eventos_obj->insertarfc($rfc, $id_evento);
        }
        //print_r($data_1);
        //exit();
        //$id_actividad = $eventos_obj->getInsertID();
        session()->setFlashdata('insertar', 'El evento fue insertado correctamente.');
        return redirect()->to(base_url("lenguas2/" . $id_actividad));
        //$prestadores = $prestador_obj->findAll();
        //echo "<pre>";
        //print_r($prestadores);
    }

    public function editar($id_evento, $id_actividad)
    {
        $evento_obj = new EventosModel();
        $evento = $evento_obj->getEvento($id_evento);
        $eventos = $evento_obj->getEventos($id_actividad);

        $lengua_obj = new ActividadModel();
        //$eventos_obj = new EventosModel();
        $datos = $evento_obj->getreporte();
        $lenguas = $lengua_obj->getgrupos();
        $comps = $lengua_obj->getcomponentes();
        $mods = $lengua_obj->getmodulos();
        $horas = $lengua_obj->gethoras();
        $espacios = $lengua_obj->getespacios();
        $profesores = $lengua_obj->getprofe();

        return view("lex/lista", [
            "actividades"   => $lenguas,
            "componentes"   => $comps,
            "modulos"       => $mods,
            "horas"         => $horas,
            "espacios"      => $espacios,
            "profesores"    => $profesores,
            "id_evento"     => $id_evento,
            "id_actividad"  => $id_actividad,
            "datos"         => $datos,
            "evento"        => $evento,
            "eventos"       => $eventos
        ]);
    }

    public function actualizarevent()
    {
        //dia lunes = dia_1
        //1.- si existe id_evento del dia lunes y no esta seleccionado: se eliminar  
        //2.- no existe id_evento del dia lunes y no esta seleccionado: no hace nada        
        //3.- si existe id_evento del dia lunes y si esta seleccionado: se actualizar 
        //4.- no existe id_evento del dia lunes y si esta seleccionado: se agregar

        $evento_obj = new EventosModel();

        session()->setFlashdata('actualizar', 'El evento fue actualizado correctamente.');

        $id_actividad = $this->request->getVar("id_actividad");
        $rfc = $this->request->getVar("rfc");
        $id_evento_1 = $this->request->getVar("id_evento_1");
        $id_espacio_1 = $this->request->getVar("id_espacio_1");
        $dia_1 = $this->request->getVar("dia_1");
        $h_inicio_1 = $this->request->getVar("h_inicio_1");
        $h_termino_1 = $this->request->getVar("h_termino_1");
        //Informacion del dia lunes 
        $data_1 = [
            "id_actividad"  => $id_actividad,
            "id_espacio"    => $id_espacio_1,
            "dia"           => $dia_1,
            "h_inicio"      => $h_inicio_1,
            "h_termino"     => $h_termino_1,
        ];
        
        //$evento_obj->update($id_evento_1, $data_1);

        if ($id_evento_1 && !$dia_1) {
            // 1.- si existe id_evento del dia lunes y no esta seleccionado → eliminar
            $evento_obj->delete($id_evento_1);
            echo "Existia el evento pero se quito la seleccion, po rlo que se elimina";

        } elseif ($id_evento_1 && $dia_1) {
            // 3.- si existe id_evento del dia lunes y si esta seleccionado → actualizar
            $evento_obj->update($id_evento_1, $data_1);
            $evento_obj->actprof($id_evento_1, $rfc);
            //Manda a un modelo en el cual se compara si hay infomacion o no para hacer los cambios
            echo "Existia el evento y se modifico, entonces se actualiza<br>
                  Considerar insertar profesor";
        } elseif ($id_evento_1 == 0 && $dia_1) {
            // 4.- no existe id_evento del dia lunes y ai esta seleccionado → insertar
            $evento_obj->insert($data_1);
            echo "No exixtia el evento y se selcciono, se crea un nuevo evento";
        }
        
        //Dia martes 
        $id_evento_2 = $this->request->getVar("id_evento_2");
        $id_espacio_2 = $this->request->getVar("id_espacio_2");
        $dia_2 = $this->request->getVar("dia_2");
        $h_inicio_2 = $this->request->getVar("h_inicio_2");
        $h_termino_2 = $this->request->getVar("h_termino_2");
        //Informacion del dia martes 
        $data_2 = [
            "id_actividad"  => $id_actividad,
            "id_espacio"    => $id_espacio_2,
            "dia"           => $dia_2,
            "h_inicio"      => $h_inicio_2,
            "h_termino"     => $h_termino_2,
        ];

        if ($id_evento_2 && !$dia_2) {
            // 1.- si existe id_evento del dia Martes y no esta seleccionado → eliminar
            $evento_obj->delete($id_evento_2);
            echo "Existia el evento pero se quito la seleccion, po rlo que se elimina";

        } elseif ($id_evento_2 && $dia_2) {
            // 3.- si existe id_evento del dia Martnes y si esta seleccionado → actualizar
            $evento_obj->update($id_evento_2, $data_2);
            $evento_obj->actprof($id_evento_2, $rfc);
            //Manda a un modelo en el cual se compara si hay infomacion o no para hacer los cambios
            echo "Existia el evento y se modifico, entonces se actualiza<br>
                  Considerar insertar profesor";
        } elseif ($id_evento_2 == 0 && $dia_2) {
            // 4.- no existe id_evento del dia Martes y ai esta seleccionado → insertar
            $evento_obj->insert($data_2);
            echo "No exixtia el evento y se selcciono, se crea un nuevo evento";
        }

        //Dia Miercoles
        $id_evento_3 = $this->request->getVar("id_evento_3");
        $id_espacio_3 = $this->request->getVar("id_espacio_3");
        $dia_3 = $this->request->getVar("dia_3");
        $h_inicio_3 = $this->request->getVar("h_inicio_3");
        $h_termino_3 = $this->request->getVar("h_termino_3");
        //Informacion del dia Miercoles 
        $data_3 = [
            "id_actividad"  => $id_actividad,
            "id_espacio"    => $id_espacio_3,
            "dia"           => $dia_3,
            "h_inicio"      => $h_inicio_3,
            "h_termino"     => $h_termino_3,
        ];

        if ($id_evento_3 && !$dia_3) {
            // 1.- si existe id_evento del dia miercoles y no esta seleccionado → eliminar
            $evento_obj->delete($id_evento_3);
            echo "Existia el evento pero se quito la seleccion, po rlo que se elimina";

        } elseif ($id_evento_3 && $dia_3) {
            // 3.- si existe id_evento del dia Miercoles y si esta seleccionado → actualizar
            $evento_obj->update($id_evento_3, $data_3);
            $evento_obj->actprof($id_evento_3, $rfc);
            //Manda a un modelo en el cual se compara si hay infomacion o no para hacer los cambios
            echo "Existia el evento y se modifico, entonces se actualiza<br>
                  Considerar insertar profesor";
        } elseif ($id_evento_3 == 0 && $dia_3) {
            // 4.- no existe id_evento del dia Miercoles y ai esta seleccionado → insertar
            $evento_obj->insert($data_3);
            echo "No exixtia el evento y se selcciono, se crea un nuevo evento";
        }

        //Dia Jueves 
        $id_evento_4 = $this->request->getVar("id_evento_4");
        $id_espacio_4 = $this->request->getVar("id_espacio_4");
        $dia_4 = $this->request->getVar("dia_4");
        $h_inicio_4 = $this->request->getVar("h_inicio_4");
        $h_termino_4 = $this->request->getVar("h_termino_4");
        //Informacion del dia Jueves
        $data_4 = [
            "id_actividad"  => $id_actividad,
            "id_espacio"    => $id_espacio_4,
            "dia"           => $dia_4,
            "h_inicio"      => $h_inicio_4,
            "h_termino"     => $h_termino_4,
        ];
        //$evento_obj->update($id_evento_1, $data_1);

        if ($id_evento_4 && !$dia_4) {
            // 1.- si existe id_evento del dia Jueves y no esta seleccionado → eliminar
            $evento_obj->delete($id_evento_4);
            echo "Existia el evento pero se quito la seleccion, po rlo que se elimina";

        } elseif ($id_evento_4 && $dia_4) {
            // 3.- si existe id_evento del dia Jueves y si esta seleccionado → actualizar
            $evento_obj->update($id_evento_4, $data_4);
            $evento_obj->actprof($id_evento_4, $rfc);
            //Manda a un modelo en el cual se compara si hay infomacion o no para hacer los cambios
            echo "Existia el evento y se modifico, entonces se actualiza<br>
                  Considerar insertar profesor";
        } elseif ($id_evento_4 == 0 && $dia_4) {
            // 4.- no existe id_evento del dia Jueves y ai esta seleccionado → insertar
            $evento_obj->insert($data_4);
            echo "No exixtia el evento y se selcciono, se crea un nuevo evento";
        }

        //Dia Viernes
        $id_evento_5 = $this->request->getVar("id_evento_5");
        $id_espacio_5 = $this->request->getVar("id_espacio_5");
        $dia_5 = $this->request->getVar("dia_5");
        $h_inicio_5 = $this->request->getVar("h_inicio_5");
        $h_termino_5 = $this->request->getVar("h_termino_5");
        //Informacion del dia Viernes 
        $data_5 = [
            "id_actividad"  => $id_actividad,
            "id_espacio"    => $id_espacio_5,
            "dia"           => $dia_5,
            "h_inicio"      => $h_inicio_5,
            "h_termino"     => $h_termino_5,
        ];

        //$evento_obj->update($id_evento_1, $data_1);

        if ($id_evento_5 && !$dia_5) {
            // 1.- si existe id_evento del dia Viernes y no esta seleccionado → eliminar
            $evento_obj->delete($id_evento_5);
            echo "Existia el evento pero se quito la seleccion, po rlo que se elimina";

        } elseif ($id_evento_5 && $dia_5) {
            // 3.- si existe id_evento del dia Vieres y si esta seleccionado → actualizar
            $evento_obj->update($id_evento_5, $data_5);
            $evento_obj->actprof($id_evento_5, $rfc);
            //Manda a un modelo en el cual se compara si hay infomacion o no para hacer los cambios
            print_r($data_5);
            echo "********* Existia el evento y se modifico, entonces se actualiza<br>
                  Considerar insertar profesor";
        } elseif ($id_evento_5 == 0 && $dia_5) {
            // 4.- no existe id_evento del dia Viernes y ai esta seleccionado → insertar
            $evento_obj->insert($data_5);
            echo "No exixtia el evento y se selcciono, se crea un nuevo evento";
        }

        //Dia Sabado 
        $id_evento_6 = $this->request->getVar("id_evento_6");
        $id_espacio_6 = $this->request->getVar("id_espacio_6");
        $dia_6 = $this->request->getVar("dia_6");
        $h_inicio_6 = $this->request->getVar("h_inicio_6");
        $h_termino_6 = $this->request->getVar("h_termino_6");
        //Informacion del dia lunes 
        $data_6 = [
            "id_actividad"  => $id_actividad,
            "id_espacio"    => $id_espacio_6,
            "dia"           => $dia_6,
            "h_inicio"      => $h_inicio_6,
            "h_termino"     => $h_termino_6,
        ];

        if ($id_evento_6 && !$dia_6) {
            // 1.- si existe id_evento del dia Sabado y no esta seleccionado → eliminar
            $evento_obj->delete($id_evento_6);
            echo "Existia el evento pero se quito la seleccion, po rlo que se elimina";

        } elseif ($id_evento_6 && $dia_6) {
            // 3.- si existe id_evento del dia Sabado y si esta seleccionado → actualizar
            $evento_obj->update($id_evento_6, $data_6);
            $evento_obj->actprof($id_evento_6, $rfc);
            //Manda a un modelo en el cual se compara si hay infomacion o no para hacer los cambios
            echo "Existia el evento y se modifico, entonces se actualiza<br>
                  Considerar insertar profesor";
        } elseif ($id_evento_6 == 0 && $dia_6) {
            // 4.- no existe id_evento del dia Sabado y ai esta seleccionado → insertar
            $evento_obj->insert($data_6);
            echo "No exixtia el evento y se selcciono, se crea un nuevo evento";
        }
                
        $this->list();
    }

    public function delete($id_evento)
    {
        $evento_obj = new EventosModel();
        $evento_obj->delete($id_evento);

        session()->setFlashdata('eliminar', 'El evento fue eliminado correctamente.');

        $lengua_obj = new ActividadModel();
        $eventos_obj = new EventosModel();
        $datos = $eventos_obj->getreporte();
        $lenguas = $lengua_obj->getgrupos();
        $comps = $lengua_obj->getcomponentes();
        $mods = $lengua_obj->getmodulos();
        $horas = $lengua_obj->gethoras();
        $espacios = $lengua_obj->getespacios();
        $profesores = $lengua_obj->getprofe();

        return view("lex/lista", [
            "actividades" => $lenguas,
            "componentes" => $comps,
            "modulos"     => $mods,
            "horas"       => $horas,
            "espacios"    => $espacios,
            "profesores"  => $profesores,
            "datos"        => $datos,
            "evento"        => '',
        ]);
    }
}
