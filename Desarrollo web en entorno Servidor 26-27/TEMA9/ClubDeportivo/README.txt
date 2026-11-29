CLUB DEPORTIVO GRANADA
1. Copiar la carpeta en htdocs de XAMPP.
2. Iniciar Apache y MySQL.
3. Importar club_deportivo.sql desde phpMyAdmin (base nueva).
4. Revisar php/conexion.php: usuario root, contraseña vacía, puerto 3307. Si MySQL usa 3306, cambiarlo.
5. Abrir http://localhost/ClubDeportivo/ (si se cambia el nombre de carpeta, cambiar también la URL).
Las contraseñas se guardan con password_hash y no se muestran en el listado por seguridad. No se pide login. La descripción del servicio se utiliza como nombre para respetar las cinco tablas del enunciado. Cancelar una cita futura equivale a borrarla, sin añadir campos. La zona de contacto es visual.
