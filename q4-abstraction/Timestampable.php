<?php

    //Name: Kevin Asare Sintim
    //Student ID: 22479606
    //Question: 4 - Abstraction

trait Timestampable
{
    public function getTimestamp(): string
    {
        return date("Y-m-d H:i:s");
    }
}
