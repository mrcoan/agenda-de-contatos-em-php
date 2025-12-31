<?php

function buscarContatoPorId($contatos, $id) {
    foreach($contatos as $contato) {
        if ($contato['id'] == $id) {
            return $contato;
        }
    }
    return null;
}