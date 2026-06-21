import os

# Carpetas a ignorar
IGNORED_DIRS = {'vendor', 'node_modules', '.git'}

# Extraer archivos recursivamente
def extract_code_from_dir(dir_path, origin):
    result = ''

    if not os.path.exists(dir_path):
        print(f'No existe: {dir_path}')
        return result

    for root, dirs, files in os.walk(dir_path):
        # Ignorar carpetas
        dirs[:] = [d for d in dirs if d.lower() not in IGNORED_DIRS]

        for file in files:
            if 'copy' in file.lower():
                continue

            file_path = os.path.join(root, file)

            try:
                with open(file_path, 'r', encoding='utf-8', errors='ignore') as f:
                    content = f.read()

                result += f'// {origin}/{file_path}\n'
                result += content + '\n\n'

            except Exception as e:
                print(f'Error leyendo {file_path}: {e}')

    return result


# Extraer archivo individual
def extract_single_file(file_path, origin):
    result = ''

    if os.path.exists(file_path):
        try:
            with open(file_path, 'r', encoding='utf-8', errors='ignore') as f:
                content = f.read()

            result += f'// {origin}/{file_path}\n'
            result += content + '\n\n'

        except Exception as e:
            print(f'Error leyendo {file_path}: {e}')

    return result


# Función principal
def main():
    base_dir = os.path.dirname(os.path.abspath(__file__))
    all_code = ''

    # 1 Controllers API
    controllers_api = os.path.join(
        base_dir,
        'app',
        'Http',
        'Controllers',
        'Api'
    )
    all_code += extract_code_from_dir(
        controllers_api,
        'ControllersApi'
    )

    # 2 Models
    models_path = os.path.join(
        base_dir,
        'app',
        'Models'
    )
    all_code += extract_code_from_dir(
        models_path,
        'Models'
    )

    # 3 Migrations
    migrations_path = os.path.join(
        base_dir,
        'database',
        'migrations'
    )
    all_code += extract_code_from_dir(
        migrations_path,
        'Migrations'
    )

    # 4 Routes
    routes_path = os.path.join(
        base_dir,
        'routes'
    )
    all_code += extract_code_from_dir(
        routes_path,
        'Routes'
    )

    # 5 .env
    env_path = os.path.join(base_dir, '.env')
    all_code += extract_single_file(
        env_path,
        'ENV'
    )

    # Guardar TXT
    output_file = os.path.join(
        base_dir,
        'contenido_laravel.txt'
    )

    with open(output_file, 'w', encoding='utf-8') as f:
        f.write(all_code)

    print(
        f'Extracción completada -> {output_file}'
    )


if __name__ == '__main__':
    main()