import mysql.connector
import cv2
import numpy as np
import tensorflow as tf
import os
from tensorflow.keras.applications import VGG16
from tensorflow.keras.models import Model
from tensorflow.keras.layers import GlobalAveragePooling2D

def cargar_imagen(ruta_imagen):
    """
    Función para cargar y preprocesar una imagen.
    """
    imagen = cv2.imread(ruta_imagen)
    imagen = cv2.resize(imagen, (224, 224))  # Cambiar tamaño a 224x224 para VGG16
    imagen = imagen.astype(np.float32) / 255.0  # Normalizar los valores de píxeles
    imagen = np.expand_dims(imagen, axis=0)  # Agregar dimensión del lote
    return imagen

def calcular_similitud(imagen_ref, imagen):
    """
    Función para calcular la similitud entre dos imágenes utilizando una red neuronal.
    """
    # Cargar el modelo VGG16 preentrenado sin las capas superiores
    base_model = VGG16(weights='imagenet', include_top=False, input_shape=(224, 224, 3))

    # Agregar una capa de pooling global y una capa completamente conectada para extraer características
    x = base_model.output
    x = GlobalAveragePooling2D()(x)
    model = Model(inputs=base_model.input, outputs=x)

    # Obtener características de las imágenes
    features_ref = model.predict(imagen_ref)
    features = model.predict(imagen)

    # Calcular la similitud de coseno entre las características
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

    # Consulta SQL para seleccionar las imágenes de la tabla "equipos"
    consulta = "SELECT id, imagen FROM equipos"

    # Ejecutar la consulta SQL
    cursor.execute(consulta)

    # Obtener todos los resultados de la consulta
    resultados = cursor.fetchall()

    # Cargar la imagen guardada en la carpeta del script
    imagen_guardada = cargar_imagen("imagen_guardada.jpg")

    # Diccionario para almacenar los IDs de los equipos y sus similitudes
    similitudes = {}

    ruta_base_imagenes = "C:/xampp/htdocs/pagina_iea/public/imagen/"

    # Iterar sobre los resultados y comparar las imágenes
    for fila in resultados:
        id_equipo = fila[0]
        ruta_imagen = fila[1]  # Obtenemos la ruta de la imagen

        # Verificar si la ruta de la imagen es válida
        if ruta_imagen is None or not isinstance(ruta_imagen, str):
            print(f"La ruta de la imagen para el equipo {id_equipo} no es válida.")
            continue

        # Construir la ruta absoluta de la imagen
        ruta_absoluta_imagen = os.path.join(ruta_base_imagenes, ruta_imagen)

        # Verificar si la ruta de la imagen existe
        if not os.path.exists(ruta_absoluta_imagen):
            print(f"La ruta de la imagen para el equipo {id_equipo} no existe.")
            continue

        imagen = cargar_imagen(ruta_absoluta_imagen)  # Cargar y preprocesar la imagen

        similitud = calcular_similitud(imagen_guardada, imagen)
        similitudes[id_equipo] = similitud


    # Cerrar cursor y conexión
    cursor.close()
    conexion.close()

    # Ordenar los resultados por similitud
    similitudes_ordenadas = sorted(similitudes.items(), key=lambda x: x[1], reverse=True)

    # Imprimir los resultados
    for id_equipo, similitud in similitudes_ordenadas:
        print("ID Equipo:", id_equipo, "- Similitud:", similitud)

except mysql.connector.Error as error:
    print("Error de conexión:", error)
