import mysql.connector

try:
    # Establecer conexión con la base de datos MySQL
    conexion = mysql.connector.connect(
        host="localhost",
        user="root",
        password="",
        database="pagina_iea"
    )

    # Crear un cursor para ejecutar consultas SQL
    cursor = conexion.cursor()

    # Consulta SQL para seleccionar solo el ID de la tabla "equipos"
    consulta = "SELECT id FROM equipos"

    # Ejecutar la consulta SQL
    cursor.execute(consulta)

    # Obtener todos los resultados de la consulta
    resultados = cursor.fetchall()

    # Lista para almacenar los IDs de los equipos
    ids_equipos = []

    # Iterar sobre los resultados y agregar los IDs a la lista
    for fila in resultados:
        # Obtener el ID de la fila y agregarlo a la lista
        id_equipo = fila[0]
        ids_equipos.append(id_equipo)

    # Cerrar cursor y conexión
    cursor.close()
    conexion.close()

    # Devolver la lista de IDs de los equipos
    print(ids_equipos)

except mysql.connector.Error as error:
    print("Error de conexión:", error)
