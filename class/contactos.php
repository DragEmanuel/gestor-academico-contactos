<?php
class contactos
{
    public $conn;

    public function __construct()
    {
        $this->conn = new sql();
    }

    private function escape($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
    }

    public function crear($id, $contacto, $puesto, $empresa, $tipo, $prioridad, $telefono, $correo, $nota, $foto)
    {
        $newId = $id . date("dmy") . bin2hex(random_bytes(5));
        $statement = $this->conn->conn->prepare(
            "INSERT INTO contacto (id, Contacto, Puesto, Empresa, Tipo, Prioridad, Telefono, Correo, Nota, Foto)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $statement->bind_param(
            "ssssssssss",
            $newId,
            $contacto,
            $puesto,
            $empresa,
            $tipo,
            $prioridad,
            $telefono,
            $correo,
            $nota,
            $foto
        );
        return $statement->execute();
    }

    public function llave($id)
    {
        return $id . date("dmy") . bin2hex(random_bytes(5));
    }

    public function contar()
    {
        $result = $this->conn->conn->query("SELECT COUNT(*) AS total FROM contacto");
        return (int) $result->fetch_assoc()["total"];
    }

    public function mostrar()
    {
        $result = $this->conn->conn->query("SELECT id, Empresa, Contacto, Foto FROM contacto ORDER BY Contacto");
        $table = '<div class="table-responsive"><table class="table table-sm table-hover align-middle w-auto contact-list"><thead><tr><th>Foto</th><th>Empresa</th><th>Contacto</th><th>Editar</th><th>Word</th></tr></thead><tbody>';

        while ($row = $result->fetch_assoc()) {
            $table .= '<tr>';
            $table .= '<td><img src="' . $this->escape($row["Foto"]) . '" class="foto" alt=""></td>';
            $table .= '<td>' . $this->escape($row["Empresa"]) . '</td>';
            $table .= '<td>' . $this->escape($row["Contacto"]) . '</td>';
            $table .= '<td><button type="button" class="btn btn-primary" onclick="actualizar(\'' 
                . $this->escape($row["id"]) . '\')"><img src="img/editar.png" style="max-width:20px;" alt="Editar"></button></td>';
            $table .= '<td><button type="button" class="btn btn-primary" onclick="mostrarword(\''
                . $this->escape($row["id"]) . '\')"><img src="img/word.png" style="max-width:20px;" alt="Word"></button></td>';
            $table .= '</tr>';
        }

        return $table . '</tbody></table></div>';
    }

    public function mostrar2()
    {
        $result = $this->conn->conn->query("SELECT id, Empresa, Contacto, Foto FROM contacto ORDER BY Contacto");
        $table = '<div class="table-responsive"><table class="table table-sm table-hover align-middle w-auto contact-list"><thead><tr><th>Foto</th><th>Empresa</th><th>Contacto</th><th>Acción</th></tr></thead><tbody>';

        while ($row = $result->fetch_assoc()) {
            $table .= '<tr>';
            $table .= '<td><img src="' . $this->escape($row["Foto"]) . '" class="foto" alt=""></td>';
            $table .= '<td>' . $this->escape($row["Empresa"]) . '</td>';
            $table .= '<td>' . $this->escape($row["Contacto"]) . '</td>';
            $table .= '<td><button type="button" class="btn btn-danger" onclick="EliminarItem(\''
                . $this->escape($row["id"]) . '\')"><img src="img/borrar.png" style="max-width:20px;" alt="Eliminar"></button></td>';
            $table .= '</tr>';
        }

        return $table . '</tbody></table></div>';
    }

    public function mostrar3()
    {
        $result = $this->conn->conn->query("SELECT Contacto, Puesto, Empresa, Tipo, Prioridad, Telefono, Correo, Nota, Foto FROM contacto");
        $table = '<table border="1"><thead><tr><th>Contacto</th><th>Puesto</th><th>Empresa</th><th>Tipo</th><th>Prioridad</th><th>Telefono</th><th>Correo</th><th>Nota</th></tr></thead><tbody>';

        while ($row = $result->fetch_assoc()) {
            $table .= '<tr>';
            foreach (["Contacto", "Puesto", "Empresa", "Tipo", "Prioridad", "Telefono", "Correo", "Nota"] as $field) {
                $table .= '<td>' . $this->escape($row[$field]) . '</td>';
            }
            $table .= '</tr>';
        }

        return $table . '</tbody></table>';
    }

    public function mostrar4()
    {
        return $this->conn->conn->query(
            "SELECT Contacto, Puesto, Empresa, Tipo, Prioridad, Telefono, Correo, Nota, Foto FROM contacto"
        );
    }

    public function modificarPlantilla($id)
    {
        $statement = $this->conn->conn->prepare("SELECT Contacto, Puesto, Empresa, Tipo, Prioridad, Telefono, Correo, Nota, Foto FROM contacto WHERE id = ?");
        $statement->bind_param("s", $id);
        $statement->execute();
        $row = $statement->get_result()->fetch_assoc();

        if (!$row) {
            return '<div class="alert alert-danger">Contacto no encontrado.</div>';
        }

        $values = array_map([$this, "escape"], $row);
        return '
        <div class="row g-3">
            <input type="hidden" id="id" name="id" value="' . $this->escape($id) . '">
            <div class="col-12 col-md-6"><label class="form-label" for="contacto">Contacto:</label><input class="form-control" id="contacto" name="contacto" value="' . $values["Contacto"] . '"></div>
            <div class="col-12 col-md-6"><label class="form-label" for="puesto">Puesto:</label><input class="form-control" id="puesto" name="puesto" value="' . $values["Puesto"] . '"></div>
            <div class="col-12 col-md-6"><label class="form-label" for="empresa">Empresa:</label><input class="form-control" id="empresa" name="empresa" value="' . $values["Empresa"] . '"></div>
            <div class="col-12 col-md-6"><label class="form-label" for="clasificacion">Tipo:</label><input class="form-control" id="clasificacion" name="clasificacion" value="' . $values["Tipo"] . '"></div>
            <div class="col-12 col-md-6"><label class="form-label" for="prioridad">Prioridad:</label><input class="form-control" id="prioridad" name="prioridad" value="' . $values["Prioridad"] . '"></div>
            <div class="col-12 col-md-6"><label class="form-label" for="telefono">Telefono:</label><input class="form-control" id="telefono" name="telefono" value="' . $values["Telefono"] . '"></div>
            <div class="col-12 col-md-6"><label class="form-label" for="correo">Correo:</label><input type="email" class="form-control" id="correo" name="correo" value="' . $values["Correo"] . '"></div>
            <div class="col-12"><label class="form-label" for="nota">Nota:</label><textarea class="form-control" id="nota" name="nota" rows="2">' . $values["Nota"] . '</textarea></div>
            <div class="col-12">
                <label class="form-label" for="foto">Foto nueva (opcional):</label>
                <div class="d-flex align-items-center gap-3">
                    <img src="' . $values["Foto"] . '" class="edit-photo-preview" alt="Foto actual">
                    <div class="flex-grow-1">
                        <input type="file" class="form-control" id="foto" name="foto" accept="image/jpeg,image/png,image/gif">
                        <div class="form-text">JPG, PNG o GIF; máximo 2 MB. Si no eliges otra, se conserva la actual.</div>
                    </div>
                </div>
            </div>
        </div>';
    }

    public function modificar($id, $contacto, $puesto, $empresa, $tipo, $prioridad, $telefono, $correo, $nota, $foto)
    {
        $statement = $this->conn->conn->prepare(
            "UPDATE contacto SET Contacto=?, Puesto=?, Empresa=?, Tipo=?, Prioridad=?, Telefono=?, Correo=?, Nota=?, Foto=? WHERE id=?"
        );
        $statement->bind_param("ssssssssss", $contacto, $puesto, $empresa, $tipo, $prioridad, $telefono, $correo, $nota, $foto, $id);
        return $statement->execute();
    }

    public function eliminar($id)
    {
        $statement = $this->conn->conn->prepare("DELETE FROM contacto WHERE id=?");
        $statement->bind_param("s", $id);
        return $statement->execute();
    }

    public function ConsultarID1($id)
    {
        $statement = $this->conn->conn->prepare("SELECT Contacto, Puesto, Empresa, Tipo, Prioridad, Telefono, Correo, Nota, Foto FROM contacto WHERE id=?");
        $statement->bind_param("s", $id);
        $statement->execute();
        $row = $statement->get_result()->fetch_assoc();
        $object = (object) [
            "contacto" => "", "puesto" => "", "empresa" => "", "tipo" => "",
            "prioridad" => "", "telefono" => "", "correo" => "", "nota" => "", "foto" => ""
        ];

        if ($row) {
            $object->contacto = $row["Contacto"];
            $object->puesto = $row["Puesto"];
            $object->empresa = $row["Empresa"];
            $object->tipo = $row["Tipo"];
            $object->prioridad = $row["Prioridad"];
            $object->telefono = $row["Telefono"];
            $object->correo = $row["Correo"];
            $object->nota = $row["Nota"];
            $object->foto = $row["Foto"];
        }

        return $object;
    }

    public function ConsultarID()
    {
        return $this->conn->conn->query(
            "SELECT Contacto, Puesto, Empresa, Tipo, Prioridad, Telefono, Correo, Nota, Foto FROM contacto"
        );
    }
}
