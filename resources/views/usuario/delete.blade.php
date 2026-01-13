<div 
    id="modal-eliminar-{{ $registro->id }}" 
    class="modal fade" 
    tabindex="-1" 
    aria-labelledby="modalEliminarLabel{{ $registro->id }}"
    aria-hidden="true"
>
    <div class="modal-dialog">
        <div class="modal-content bg-danger">
            <form action="{{ route('usuarios.destroy', $registro->id) }}" method="POST">
                @csrf
                @method('DELETE')

                <div class="modal-header">
                    <h5 class="modal-title" id="modalEliminarLabel{{ $registro->id }}">
                        Eliminar registro
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    ¿Desea eliminar el registro <strong>{{ $registro->name }}</strong>?
                </div>

                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">
                        Cerrar
                    </button>
                    <button type="submit" class="btn btn-outline-light">
                        Eliminar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
