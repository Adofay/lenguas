<?php
//********************************************************************************************************
// U N A M 
// Funciones Ing. Jose Felipe Ramos Garcia
// FES ZARAGOZA-UNAM
//Funciones migrar formato de Excel en la tabla formato, a las tablas correspondientes
//********************************* FUNCIONES GENERALES ********************************************/
$titpagina="ver. 2.0. DEPARTAMENTO DE SISTEMAS Y TECNOLOGiAS DE LA INFORMACIoN";
$nomsistema="MIGRACI&OacuteN SAEF FES ZARAGOZA-UNAM";
$base = "pruebas:204:dbfesis";


function getValRfc($rfc)
{

    $conn = conexion_servidor();

    $sql_query = "SELECT rfc FROM public.profesores where rfc = '".$rfc."';";
        
        $registro = pg_query ($conn,$sql_query);
        $row = pg_fetch_array($registro);   
       
    if($row)
       $rfc = $row["rfc"];

    pg_close($conn);

    if(!isset($rfc))
            $rfc = 'ZZZZ000000';        

    return $rfc;
}

function ejecuta_query($query)      
{
    $conn = conexion_servidor();
    //pg_exec($conn, $query);
    //pg_close ($conn);       

    $result = pg_exec($conn, $query);

    if (!$result) 
        { 
        return FALSE;  
        }
    else
        {
        return TRUE;
        }

    pg_close ($conn);

}

function sAreaper()
{
    $conn = conexion_servidor();
       
        $sql_query = "SELECT t1.id_periodo, t1.tipo, t1.nombre, t1.fecha_inicio, t1.fecha_fin, t1.estado, c1.id_area, c1.are_nombre
                        FROM periodos t1 
                        join areas_periodo t2 using(id_periodo, tipo) 
                        join areas c1 using(id_area)
                        where t1.estado in (1,2) order by t1.id_periodo, c1.id_area;"; 

    //echo $sql_query;

    echo "<FORM NAME='areas' METHOD='POST' ACTION='migrarper.php'>";        
    echo "<select name='infoperioarea' id='infoperioarea'>";
    //echo "<select name='id_area' id='id_area'>";
    echo "<option value='0'> -- Seleccione -- </option>";
    $registros = pg_query ($conn,$sql_query);
    while($datos = pg_fetch_array ($registros))
    {
        
                $id_periodo = $datos['id_periodo'];
                $tipo = $datos['tipo'];
                $nombre = $datos['nombre'];
                $id_area = $datos['id_area'];
                $are_nombre = $datos['are_nombre'];
                $fecha_ini = $datos['fecha_inicio'];
                $fecha_fin = $datos['fecha_fin'];

                echo "<option value=".$id_periodo.":".$tipo.":".$id_area.":".$fecha_ini.":".$fecha_fin.">".$id_periodo."->".$tipo."->".$nombre."->".$are_nombre."</option>";
                //echo "<option value=".$id_area.">".$id_periodo."->".$tipo."->".$nombre."->".$are_nombre."</option>";
                
    }
    echo "</select>";
        echo "<input name='idopcion' type='hidden' id='idopcion' value='1'>";
        echo "<input name='consultar' type='submit' id='consultar' value='Ejecutar Migracion'>";
        echo "</FORM><br>";        
        
    pg_close($conn);
}

//getIdgrupo($grupo,$id_area);
function getIdgrupo($grp_clave,$id_area)
{
    $conn = conexion_servidor();
    $sql_query = "select id_grupo from grupos where id_area = $id_area and grp_clave = '$grp_clave';";
    echo $sql_query." <br>";
    
    $registro = pg_query ($conn,$sql_query);
    $row = pg_fetch_array($registro);   
       
    if($row)
       $id_grupo = $row["id_grupo"];
    
    pg_close($conn);
        
    return $id_grupo;
}

//getIdComponente;
function getIdComponente($componente,$id_area)
{
    $conn = conexion_servidor();
    $sql_query = "select id_componente from componentes where id_area = $id_area and comp_nombre = '$componente';";
    echo $sql_query." <br>";
    
    $registro = pg_query ($conn,$sql_query);
    $row = pg_fetch_array($registro);   
       
    if($row)
       $id_componente = $row["id_componente"];
    
    pg_close($conn);
        
    return $id_componente;
}


//getIdgrupo($grupo,$id_area);
function InsertAct($cve_modulo,$id_area, $id_grupo, $id_componente, $id_periodo, $tipo)
{
    $conn = conexion_servidor();

    $sql_query2 = "select max(id_actividad) + 1 as id_actividad from actividades;";
    echo $sql_query2."<br>";

    $registro2 = pg_query ($conn,$sql_query2);
    $row2 = pg_fetch_array($registro2);   

    if($row2)
            $id_actividad = $row2["id_actividad"];


    $sql_actividad = "INSERT INTO public.actividades(id_actividad, cve_modulo, id_area, id_grupo, id_componente, id_periodo, tipo) values($id_actividad,$cve_modulo,$id_area, $id_grupo, $id_componente, $id_periodo,'$tipo');";

    echo " -> ".$sql_actividad."<br><br>";

    $result = pg_exec($conn, $sql_actividad);

    if (!$result) 
        { 
        exit;
        }

    pg_close($conn);

    return $id_actividad;
}


//getIdAct2($cve_modulo, $id_area, $id_grupo, $id_componente, $id_periodo, $tipoper);
function getIdAct2($cve_modulo,$id_area, $id_grupo, $id_componente, $id_periodo, $tipo)
{

    $conn = conexion_servidor();

    //verificar si ya existe un id_actividad
	$sql_query = "select id_actividad from actividades 
			where cve_modulo =$cve_modulo and 
				id_area =$id_area and 
				id_grupo =$id_grupo and 
				id_componente = $id_componente and 
				id_periodo =$id_periodo and
       			tipo = '$tipo';";

    //$sql_query2 = "select max(id_actividad) + 1 as id_actividad from actividades;";

    echo $sql_query."<br>";

    $registro = pg_query ($conn,$sql_query);
    $row = pg_fetch_array($registro);   
       
    if($row)
        $id_actividad = $row["id_actividad"];
    
    
    if(!isset($id_actividad))
    {
        $id_actividad = InsertAct($cve_modulo,$id_area, $id_grupo, $id_componente, $id_periodo, $tipo);
    }

    return $id_actividad;

}

//getIdEspacio($espacio);
function getIdEspacio($espacio)
{

    $conn = conexion_servidor();

    $sql_query = "SELECT id_espacio FROM public.espacios where nombre = '".$espacio."';";
        
    $registro = pg_query ($conn,$sql_query);
    $row = pg_fetch_array($registro);   
       
    if($row)
        $id_espacio = $row["id_espacio"];
    
    pg_close($conn);

    return $id_espacio;
}

//getIdDia($dia);
function getIdDia($dia)
{
    
        if($dia == "LUNES" or $dia == "LUN")
            $id_dia = 1;

        if($dia == "MARTES" or $dia == "MAR")
            $id_dia = 2;

        if($dia == "MIERCOLES" or $dia == "MIE")
            $id_dia = 3;

        if($dia == "JUEVES" or $dia == "JUE")
            $id_dia = 4;

        if($dia == "VIERNES" or $dia == "VIE")
            $id_dia = 5;

        if($dia == "SABADO" or $dia == "SAB")
            $id_dia = 6;

        if($dia == "LUNES A VIERNES" or  $dia == "LUN-MAR-MIE-JUE-VIE")
            $id_dia = 7;

           //POR IMPLEMENTAR LLEGANDO LOS FORMATOS
            // 8   LUN-MAR-MIE-JUE
            // 9   LUN-MAR-MIE
            // 10  LUN-MAR
            // 11  MAR-MIE-JUE-VIE
            // 12  MAR-MIE-JUE
            // 13  MAR-MIE
            // 14  MIE-JUE-VIE
            // 15  MIE-JUE
            // 16  JUE-VIE

        //DIAS: 1-2-3-4
        if($dia == "LUN-MAR-MIE-JUE")
            $id_dia = 8;

        //DIAS: 1-2-3
        if($dia == "LUN-MAR-MIE")
            $id_dia = 9;

        //DIAS: 1-2
        if($dia == "LUN-MAR")
            $id_dia = 10;

        //DIAS: 2-3-4-5
        if($dia == "MAR-MIE-JUE-VIE")
            $id_dia = 11;

        //DIAS: 2-3-5
        if($dia == "MAR-MIE-VIE")
            $id_dia = 12;

        //DIAS: 2-3
        if($dia == "MAR-MIE")
            $id_dia = 13;

        //DIAS: 3-4-5
        if($dia == "MIE-JUE-VIE")
            $id_dia = 14;

        //DIAS: 3-4
        if($dia == "MIE-JUE")
            $id_dia = 15;

        //DIAS: 4-5
        if($dia == "JUE-VIE")
            $id_dia = 16;

        //DIAS: 2-3-4
        if($dia == "MAR-MIE-JUE")
            $id_dia = 17;

        return $id_dia;
}


//getIdEvento3($id_actividad, $id_espacio, $id_dia, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
function getIdEvento3($id_actividad, $id_espacio, $dia, $h_inicio, $h_termino, $fecha_inicio, $fecha_termino)
 {

    $conn = conexion_servidor();

      $sql_query = "SELECT id_evento FROM eventos
                    WHERE id_actividad=$id_actividad AND 
                    id_espacio=$id_espacio AND 
                    dia=$dia  AND 
                    h_inicio='$h_inicio' AND 
                    h_termino='$h_termino' AND 
                    fecha_inicio='$fecha_inicio' AND 
                    fecha_termino='$fecha_termino';";


    echo $sql_query."<br>";

    $registro = pg_query ($conn,$sql_query);
    $row = pg_fetch_array($registro);   
       
    if($row)
        $id_evento = $row["id_evento"];

    echo "VALOR ID_EVENTO.".$id_evento;

    //En caso de no regresar ningun valor regresamos un maximo mas 1 para insertar
    if(!isset($id_evento))
    {
        $sql_query = "select max(id_evento)+1 as id_evento from eventos;";
        echo $sql_query."<br>";

        $registro = pg_query ($conn,$sql_query);
        $row = pg_fetch_array($registro);   
           
        if($row)
            $id_evento = $row["id_evento"];
    }

    pg_close($conn);
    return $id_evento;

}


//InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i);
function InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i)
{
    //puede haber mas de un rfc en un mismo registro
    //5 TABLA public.profesores_eventos
    if(strlen($rfc1) == 13 or strlen($rfc1) == 10 )
    {
        $rfc1 = getValRfc($rfc1);
        $sql_profesor_evento = "INSERT INTO public.profesores_eventos(id_evento, rfc) VALUES ($id_evento,'".$rfc1."');";
        echo $i." prof1 -> ".$sql_profesor_evento."<br>";
        ejecuta_query($sql_profesor_evento);
    }                
    if(strlen($rfc2) == 13 or strlen($rfc2) == 10)
    {
        $rfc2 = getValRfc($rfc2);
        $sql_profesor_evento = "INSERT INTO public.profesores_eventos(id_evento, rfc) VALUES ($id_evento,'".$rfc2."');";
        echo $i." prof2 -> ".$sql_profesor_evento."<br>";
        ejecuta_query($sql_profesor_evento);
    }
    if(strlen($rfc3) == 13 or strlen($rfc3) == 10)
    {
        $rfc3 = getValRfc($rfc3);
        $sql_profesor_evento = "INSERT INTO public.profesores_eventos(id_evento, rfc) VALUES ($id_evento,'".$rfc3."');";
        echo $i." prof3 -> ".$sql_profesor_evento."<br>";
        ejecuta_query($sql_profesor_evento);
    }
    if(strlen($rfc4) == 13 or strlen($rfc4) == 10)
    {
        $rfc4 = getValRfc($rfc4);
        $sql_profesor_evento = "INSERT INTO public.profesores_eventos(id_evento, rfc) VALUES ($id_evento,'".$rfc4."');";
        echo $i." prof4 -> ".$sql_profesor_evento."<br>";
        ejecuta_query($sql_profesor_evento);
    }
    if(strlen($rfc5) == 13 or strlen($rfc5) == 10)
    {
        $rfc5 = getValRfc($rfc5);
        $sql_profesor_evento = "INSERT INTO public.profesores_eventos(id_evento, rfc) VALUES ($id_evento,'".$rfc5."');";
        echo $i." prof5 -> ".$sql_profesor_evento."<br>";
        ejecuta_query($sql_profesor_evento);
    }
    if(strlen($rfc6) == 13 or strlen($rfc6) == 10)
    {
        $rfc6 = getValRfc($rfc6);
        $sql_profesor_evento = "INSERT INTO public.profesores_eventos(id_evento, rfc) VALUES ($id_evento,'".$rfc6."');";
        echo $i." prof6 -> ".$sql_profesor_evento."<br>";
        ejecuta_query($sql_profesor_evento);
    }

}


function sFormato($infoperioarea)
{
    $conn = conexion_servidor();

    //Modifico Felipe 27/11/20119

    echo "LLEGA: ".$infoperioarea;

    $pertipoareafechs = explode(":", $infoperioarea);

    print_r($pertipoareafechs);

    //$id_periodo.":".$tipo.":".$id_area.":".$fecha_ini.":".$fecha_fin
    $id_periodo = $pertipoareafechs[0];
    $tipoper = $pertipoareafechs[1];
    $id_area = $pertipoareafechs[2];
    $fecha_ini = $pertipoareafechs[3];
    $fecha_fin = $pertipoareafechs[4];



    //$area = getArea($id_area);
    //echo "PROCESANDO FORMATO DE:".$area."<br>";
    echo "<br> CONSULTA ****************************************************************************** <br>";

    $sql_query = "SELECT id, cve_modulo, modulo, grupo, dia, h_inicio, h_fin, espacio, 
       cupo_solicitado, campus, rfc1, prof1, rfc2, prof2, rfc3, prof3, rfc4, prof4, rfc5, prof5, rfc6, prof6, desctipo_t_c_p, tipo, 
       otroprof, id_componente FROM public.formato WHERE id_area=$id_area and estado='0';";    

    echo $sql_query."<br>";
   
    $registro = pg_query($conn, $sql_query);

    //los registros que vamos a migrar a las nuevas tablas
    $registros = pg_numrows($registro);
        
    if($registros>0)
    {
        //contador 
        $i=1;
        //Verifica si no hemos cambiado de modulo
        //LIMPIAR LAS VARIBLES

        while ($row = pg_fetch_array($registro))
        {
            //variables
            $id = $row["id"];
            $desctipo_t_c_p = $row["desctipo_t_c_p"];
            $tipo = $row["tipo"];
            $grupo = $row["grupo"];
            $cve_modulo = $row["cve_modulo"];
            $espacio = trim($row["espacio"]);
            $dia = $row["dia"];
            $h_inicio = $row["h_inicio"];
            $h_termino = $row["h_fin"];
            
            $rfc1 = trim($row["rfc1"]);                
            $rfc2 = trim($row["rfc2"]);
            $rfc3 = trim($row["rfc3"]);
            $rfc4 = trim($row["rfc4"]);
            $rfc5 = trim($row["rfc5"]);
            $rfc6 = trim($row["rfc6"]);

            //DESGLOSAR EL REGISTRO ACTUAL EN 3 tablas 
            //public.actividades -> public.eventos -> public.profesores_eventos

            //1.- Validar el cve_modulo exista en la tabla public.modulos 
            //2.- validar el id_area 
            
            //En caso que el registro sea componente ENF-220, PSI-210
            if($id_area == 901 or $id_area == 902 or $id_area == 220 or $id_area == 210 or $id_area == 213 or $id_area == 201 or $id_area == 118  or $id_area == 227 or  $id_area == 202 or $id_area == 208)
            {
                //no solo carrera: ENFERMERIA
                $id_componente = $row["id_componente"];    
            }

            //En caso que el registro sea lenguas extranjeras
            if($id_area == 69)
            {
                $id_componente = getIdComponente($componente,$id_area);                
            }


            //1 TABLA public.actividades    
            //INSERT INTO public.actividades(id_actividad, cve_modulo, id_area, id_grupo, id_componente, id_periodo, tipo)
            //necesitamos conocer el id_actividad para insertar en las tablas de componetes y evento            
            $id_grupo = getIdgrupo($grupo,$id_area);

            if($id_grupo == "")
            {
                echo "GRUPO NO LOCALIZADO: ".$grupo." DEL AREA:".$id_area."<BR><br>";
                exit();
            }

            //Modifico Felipe 27/11/2019

echo "id_periodo: ".$id_periodo."<br>";
echo "tipoper: ".$tipoper."<br>";
echo "id_area: ".$id_area."<br>";
echo "fecha_ini: ".$fecha_ini."<br>";
echo "fecha_fin: ".$fecha_fin."<br>";

            //$id_actividad = getIdAct2($cve_modulo, $id_area, $id_grupo, $id_componente, $id_periodo, $tipoper);

            $id_actividad = getIdAct2($cve_modulo, $id_area, $id_grupo, $id_componente, $id_periodo, $tipoper);

            echo "<br>.".$i."LLENA actividad *************".$cve_modulo." ".$id_area." ".$id_grupo." ".$id_componente." ".$id_periodo." ".$tipoper."************ <br>";
            /*
            if($id_actividad == 1)
            {
            $sql_actividad = "INSERT INTO public.actividades(id_actividad, cve_modulo, id_area, id_grupo, id_componente, id_periodo, tipo) values($id_actividad,$cve_modulo,$id_area, $id_grupo, $id_componente, $id_periodo,'$tipoper');";

            echo $i." -> ".$sql_actividad."<br><br>";
            $banact = ejecuta_query($sql_actividad);

            }
            else    
            {

            //$sql_actividad = "INSERT INTO public.actividades(id_actividad, cve_modulo, id_area, id_grupo, id_componente, id_periodo, tipo) values($id_actividad,$cve_modulo,$id_area, $id_grupo, $id_componente, $id_periodo,'$tipoper');";

            echo $i." Existe actividad con id -> ".$id_actividad."<br><br>";
            $banact = TRUE;
            }
            */




            //si logro insertar actividad
            if($id_actividad)
                {
                    $valortabla = "A";
                    $sql_upedoact = "UPDATE formato SET estado=estado||'$valortabla' WHERE id=$id AND id_area=$id_area;";
                    echo $i." -> ".$sql_upedoact."<br><br>";
                    ejecuta_query($sql_upedoact);                
                }
            else{

                echo "Error en la Actividad".$id_actividad." Modulo".$cve_modulo;
                exit;
            }


            //3 TABLA public.evento
            //$id_evento = getIdEvento();
            $id_espacio = getIdEspacio($espacio);
            //puede haber mas de un díen un mismo registro por ejemplo "LUNES-VIERNES"
            $id_dia = getIdDia($dia);
            //las fechas dependen del periodo y tipo que se trate
            echo "<br> LLENA eventos ****************************************************************************** <br>";

            //Si es menor a 7, entonces son dias sencillos (lun o mar o mie o juv o vie)
            if( $id_dia < 7 )
            {
            //DIA ESPECIFICO
                $id_evento = getIdEvento3($id_actividad, $id_espacio, $id_dia, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, $id_dia, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";

                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia solo ".$id_dia." :".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i);

                $sql_upedoact = "UPDATE formato SET estado=estado||'B' WHERE id=$id AND id_area=$id_area;";
                echo $i." -> ".$sql_upedoact."<br><br>";
                ejecuta_query($sql_upedoact);                                         

            }

            //LUN-MAR-MIE-JUE-VIE = 7
            if( $id_dia == 7)
            {
            //LUN
                $id_evento = getIdEvento3($id_actividad, $id_espacio, 1, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, 1, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";
                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia 1:".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i);

             //MAR
                $id_evento = getIdEvento3($id_actividad, $id_espacio, 2, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, 2, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";
                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia 2:".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i);                                        

            //MIE
                $id_evento = getIdEvento3($id_actividad, $id_espacio, 3, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, 3, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";
                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia 3:".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i); 

            //JUE
                $id_evento = getIdEvento3($id_actividad, $id_espacio, 4, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, 4, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";
                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia 4:".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i); 

            //VIE                                
                $id_evento = getIdEvento3($id_actividad, $id_espacio, 5, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, 5, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";
                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia 5:".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i); 

                $sql_upedoact = "UPDATE formato SET estado=estado||'B' WHERE id=$id AND id_area=$id_area;";
                echo $i." -> ".$sql_upedoact."<br><br>";
                ejecuta_query($sql_upedoact);                                         


            }

            //LUN-MAR-MIE-JUE-VIE = 7
            //POR IMPLEMENTAR LLEGANDO LOS FORMATOS


            // 8   LUN-MAR-MIE-JUE
            if( $id_dia == 8)
            {
            //LUN
                $id_evento = getIdEvento3($id_actividad, $id_espacio, 1, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, 1, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";
                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia 1:".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i);

             //MAR
                $id_evento = getIdEvento3($id_actividad, $id_espacio, 2, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, 2, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";
                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia 2:".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i);                                        

            //MIE
                $id_evento = getIdEvento3($id_actividad, $id_espacio, 3, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, 3, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";
                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia 3:".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i); 

            //JUE
                $id_evento = getIdEvento3($id_actividad, $id_espacio, 4, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, 4, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";
                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia 4:".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i); 

                $sql_upedoact = "UPDATE formato SET estado=estado||'B' WHERE id=$id AND id_area=$id_area;";
                echo $i." -> ".$sql_upedoact."<br><br>";
                ejecuta_query($sql_upedoact);                                         

            }   

            // 9   LUN-MAR-MIE
            if( $id_dia == 9)
            {
            //LUN
                $id_evento = getIdEvento3($id_actividad, $id_espacio, 1, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, 1, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";
                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia 1:".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i);

             //MAR
                $id_evento = getIdEvento3($id_actividad, $id_espacio, 2, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, 2, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";
                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia 2:".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i);                                        

            //MIE
                $id_evento = getIdEvento3($id_actividad, $id_espacio, 3, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, 3, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";
                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia 3:".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i); 


                $sql_upedoact = "UPDATE formato SET estado=estado||'B' WHERE id=$id AND id_area=$id_area;";
                echo $i." -> ".$sql_upedoact."<br><br>";
                ejecuta_query($sql_upedoact);     
            }

            // 10  LUN-MAR
            if( $id_dia == 10)
            {
            //LUN
                $id_evento = getIdEvento3($id_actividad, $id_espacio, 1, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, 1, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";
                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia 1:".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i);

             //MAR
                $id_evento = getIdEvento3($id_actividad, $id_espacio, 2, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, 2, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";
                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia 2:".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i);                                        

                $sql_upedoact = "UPDATE formato SET estado=estado||'B' WHERE id=$id AND id_area=$id_area;";
                echo $i." -> ".$sql_upedoact."<br><br>";
                ejecuta_query($sql_upedoact);     
            }

            // 11  MAR-MIE-JUE-VIE            
            if( $id_dia == 11)
            {
             //MAR
                $id_evento = getIdEvento3($id_actividad, $id_espacio, 2, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, 2, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";
                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia 2:".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i);                                        

            //MIE
                $id_evento = getIdEvento3($id_actividad, $id_espacio, 3, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, 3, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";
                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia 3:".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i); 

            //JUE
                $id_evento = getIdEvento3($id_actividad, $id_espacio, 4, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, 4, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";
                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia 4:".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i);
            //VIE                                
                $id_evento = getIdEvento3($id_actividad, $id_espacio, 5, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, 5, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";
                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia 5:".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i); 

                $sql_upedoact = "UPDATE formato SET estado=estado||'B' WHERE id=$id AND id_area=$id_area;";
                echo $i." -> ".$sql_upedoact."<br><br>";
                ejecuta_query($sql_upedoact);  
            }   

            // 12  MAR-MIE-JUE
            if( $id_dia == 12)
            {
             //MAR
                $id_evento = getIdEvento3($id_actividad, $id_espacio, 2, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, 2, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";
                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia 2:".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i);                                        

            //MIE
                $id_evento = getIdEvento3($id_actividad, $id_espacio, 3, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, 3, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";
                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia 3:".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i); 

            //JUE
                $id_evento = getIdEvento3($id_actividad, $id_espacio, 4, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, 4, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";
                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia 4:".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i);
            //
                $sql_upedoact = "UPDATE formato SET estado=estado||'B' WHERE id=$id AND id_area=$id_area;";
                echo $i." -> ".$sql_upedoact."<br><br>";
                ejecuta_query($sql_upedoact);  
            }   

            // 13  MAR-MIE
            if( $id_dia == 13)
            {
             //MAR
                $id_evento = getIdEvento3($id_actividad, $id_espacio, 2, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, 2, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";
                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia 2:".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i);                                        

            //MIE
                $id_evento = getIdEvento3($id_actividad, $id_espacio, 3, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, 3, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";
                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia 3:".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i);
                
                $sql_upedoact = "UPDATE formato SET estado=estado||'B' WHERE id=$id AND id_area=$id_area;";
                echo $i." -> ".$sql_upedoact."<br><br>";
                ejecuta_query($sql_upedoact); 

            }
            // 14  MIE-JUE-VIE
            if( $id_dia == 14)
            {
            //MIE
                $id_evento = getIdEvento3($id_actividad, $id_espacio, 3, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, 3, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";
                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia 3:".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i); 

            //JUE
                $id_evento = getIdEvento3($id_actividad, $id_espacio, 4, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, 4, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";
                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia 4:".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i); 

            //VIE                                
                $id_evento = getIdEvento3($id_actividad, $id_espacio, 5, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, 5, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";
                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia 5:".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i); 

                $sql_upedoact = "UPDATE formato SET estado=estado||'B' WHERE id=$id AND id_area=$id_area;";
                echo $i." -> ".$sql_upedoact."<br><br>";
                ejecuta_query($sql_upedoact);                                         
            }


            // 15  MIE-JUE
            if( $id_dia == 15)
            {
            //MIE
                $id_evento = getIdEvento3($id_actividad, $id_espacio, 3, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, 3, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";
                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia 3:".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i); 

            //JUE
                $id_evento = getIdEvento3($id_actividad, $id_espacio, 4, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, 4, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";
                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia 4:".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i); 

                $sql_upedoact = "UPDATE formato SET estado=estado||'B' WHERE id=$id AND id_area=$id_area;";
                echo $i." -> ".$sql_upedoact."<br><br>";
                ejecuta_query($sql_upedoact);                                         
            }

            // 16  JUE-VIE
            if( $id_dia == 16)
            {
            //JUE
                $id_evento = getIdEvento3($id_actividad, $id_espacio, 4, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, 4, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";
                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia 4:".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i); 

            //VIE                                
                $id_evento = getIdEvento3($id_actividad, $id_espacio, 5, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, 5, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";
                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia 5:".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i); 

                $sql_upedoact = "UPDATE formato SET estado=estado||'B' WHERE id=$id AND id_area=$id_area;";
                echo $i." -> ".$sql_upedoact."<br><br>";
                ejecuta_query($sql_upedoact);                                         


            }

            // 17  MAR-MIE-JUE
            if( $id_dia == 17)
            {
             //MAR
                $id_evento = getIdEvento3($id_actividad, $id_espacio, 2, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, 2, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";
                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia 2:".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i);                                        

            //MIE
                $id_evento = getIdEvento3($id_actividad, $id_espacio, 3, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, 3, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";
                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia 3:".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i); 

            //JUE
                $id_evento = getIdEvento3($id_actividad, $id_espacio, 4, $h_inicio, $h_termino, $fecha_ini, $fecha_fin);
                $sql_evento = "INSERT INTO public.eventos(id_evento, id_actividad, id_espacio, dia, h_inicio, h_termino, fecha_inicio, fecha_termino) VALUES ($id_evento, $id_actividad, $id_espacio, 4, '".$h_inicio."', '".$h_termino."', '$fecha_ini', '$fecha_fin');";
                echo $i." -> ".$sql_evento."<br>";
                $baneven = ejecuta_query($sql_evento);
                echo "Valor bandera Evento dia 4:".$baneven;
                echo "<br> LLENA profesores_eventos con el ".$id_evento."**************************************************** <br>";
                InProf($id_evento,$rfc1,$rfc2,$rfc3,$rfc4,$rfc5,$rfc6,$i); 

                $sql_upedoact = "UPDATE formato SET estado=estado||'B' WHERE id=$id AND id_area=$id_area;";
                echo $i." -> ".$sql_upedoact."<br><br>";
                ejecuta_query($sql_upedoact);                                         


            }


            echo "**************************************************************************************************************<br>";
            $i=$i+1;
            $valortabla = "";
        }       
    }
}    


?>

