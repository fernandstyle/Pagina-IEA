import mysql.connector
import cv2
import numpy as np
import tensorflow as tf
import os
from tensorflow.keras.applications import VGG16
from tensorflow.keras.models import Model
from tensorflow.keras.layers import GlobalAveragePooling2D
import json
import sys

# Asegurarnos de que la salida de la consola utilice UTF-8
sys.stdout.reconfigure(encoding='utf-8')

# Configurar TensorFlow para reducir la verbosidad
os.environ['TF_CPP_MIN_LOG_LEVEL'] = '2'  # Solo muestra errores y advertencias críticos

# Definir el umbral de similitud deseado
umbral = 0.97


def cargar_imagen(ruta_imagen):
    """
    Función para cargar y preprocesar una imagen.
    """
    imagen = cv2.imread(ruta_imagen)
    if imagen is None:
        return None
    imagen = cv2.resize(imagen, (224, 224))  # Cambiar tamaño a 224x224 para VGG16
    imagen = imagen.astype(np.float32) / 255.0  # Normalizar los valores de píxeles
    imagen = np.expand_dims(imagen, axis=0)  # Agregar dimensión del lote
    return imagen

def calcular_similitud(features_ref, features):
    """
    Función para calcular la similitud entre dos conjuntos de características utilizando la similitud de coseno.
    """
    similarity = np.dot(features_ref, features.T) / (np.linalg.norm(features_ref) * np.linalg.norm(features))
    return similarity[0][0]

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

    # Consulta SQL para seleccionar las imágenes de la tabla "imagenes" y sus relaciones con los equipos
    consulta = """
    SELECT equipo_id, ruta FROM imagenes
    """

    # Ejecutar la consulta SQL
    cursor.execute(consulta)

    # Obtener todos los resultados de la consulta
    resultados = cursor.fetchall()

    # Cargar la imagen guardada en la carpeta del script
    imagen_guardada = cargar_imagen("C:/xampp/htdocs/pagina_iea/storage/python_scripts/imagenguardada.jpeg")
    if imagen_guardada is None:
        raise ValueError("La imagen guardada no se pudo cargar.")

    # Ruta base para las imágenes
    ruta_base_imagenes = "C:/xampp/htdocs/pagina_iea/public/imagen/"

    # Cargar el modelo VGG16 preentrenado sin las capas superiores
    base_model = VGG16(weights='imagenet', include_top=False, input_shape=(224, 224, 3))

    # Agregar una capa de pooling global y una capa completamente conectada para extraer características
    x = base_model.output
    x = GlobalAveragePooling2D()(x)
    model = Model(inputs=base_model.input, outputs=x)

    # Obtener características de la imagen guardada
    features_ref = model.predict(imagen_guardada, verbose=0)

    # Diccionario para almacenar las similitudes por equipo
    equipos_similitudes = {}

    # Iterar sobre los resultados y comparar las imágenes
    for fila in resultados:
        equipo_id = fila[0]
        ruta_imagen = fila[1]  # Obtenemos la ruta de la imagen

        # Verificar si la ruta de la imagen es válida
        if not ruta_imagen:
            continue

        # Construir la ruta absoluta de la imagen
        ruta_absoluta_imagen = os.path.join(ruta_base_imagenes, ruta_imagen)

        # Verificar si la ruta de la imagen existe
        if not os.path.exists(ruta_absoluta_imagen):
            continue

        # Cargar y preprocesar la imagen
        imagen = cargar_imagen(ruta_absoluta_imagen)
        if imagen is None:
            continue

        # Obtener características de la imagen actual
        features = model.predict(imagen, verbose=0)

        # Calcular la similitud entre la imagen guardada y la imagen actual
        similitud = calcular_similitud(features_ref, features)
        print(similitud)
        # Almacenar la similitud si es mayor al umbral
        if similitud > umbral:
            if equipo_id not in equipos_similitudes:
                equipos_similitudes[equipo_id] = []
            equipos_similitudes[equipo_id].append(similitud)
    print(equipos_similitudes)
    # Filtrar los equipos que tienen al menos una similitud mayor al umbral
    ids_equipos_filtrados = list(equipos_similitudes.keys())
    # Verificar si hay IDs de equipos filtrados antes de ordenar
    if ids_equipos_filtrados:
        # Construir la consulta SQL para seleccionar los equipos ordenados por similitud
        consulta_equipos = """
        SELECT * FROM equipos
        WHERE id IN ({})
        ORDER BY FIELD(id, {})
        """.format(','.join(map(str, ids_equipos_filtrados)), ','.join(map(str, ids_equipos_filtrados)))

        # Ejecutar la consulta SQL para obtener los equipos filtrados y ordenados
        cursor.execute(consulta_equipos)

        # Obtener los resultados de la consulta
        equipos_filtrados = cursor.fetchall()
    else:
        print("No se encontraron equipos filtrados.")

    #print(ids_equipos_filtrados)
    # Cerrar cursor y conexión
    cursor.close()
    conexion.close()

    # Imprimir la lista de IDs de equipos filtrados
    print(json.dumps(ids_equipos_filtrados, ensure_ascii=False))

except mysql.connector.Error as error:
    print("Error de conexión:", error)
except Exception as e:
    print("Ocurrió un error:", str(e))
