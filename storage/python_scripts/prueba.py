import os
import sys
import shutil

def guardar_imagen(ruta_imagen_temporal):
    try:
        # Obtener la ruta del directorio actual del script Python
        directorio_actual = os.path.dirname(os.path.abspath(__file__))
        
        # Definir la ruta de destino para guardar la imagen en el mismo directorio que el script
        ruta_destino = os.path.join(directorio_actual, 'imagen_guardada.jpg')

        # Copiar la imagen temporal a la ubicación de destino
        shutil.copy(ruta_imagen_temporal, ruta_destino)
        print("Imagen guardada correctamente en:", ruta_destino)
    except Exception as e:
        print("Error al guardar la imagen:", e)

if __name__ == "__main__":
    # Se espera que se pase la ruta de la imagen temporal como argumento de línea de comandos
    if len(sys.argv) == 2:
        ruta_imagen_temporal = sys.argv[1]
        guardar_imagen(ruta_imagen_temporal)
    else:
        print("Uso: python guardar_imagen.py [ruta_imagen_temporal]")