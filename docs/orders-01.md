# Ordenes de Servicio

Ten en cuenta que hice un rollback a varias migraciones, particularmente las que se refieren a clientes (Customer), vehículos (Vehicles) y cambié el lugar de CustomerNote para poder tener una FK nullable a la orden de servicio. Por lo que será necesario correr los seeders.

## ServiceOrder

ServiceOrder tiene las órdenes de servicio para un Vehicle de un Customer. Vamos a necesitar que revises el factory y el seeder. Los datos deberán ser correctos, no deberá haber una orden de servicio sin un auto.

El flujo de trabajo para los estados es:

- received -> diagnosing
- diagnosing -> awaiting_approval
- awaiting_approval -> approved
- awaiting_approval -> cancelled
- approved -> in_progress
- in_progress -> on_hold
- in_progress -> completed
- on_hold -> in_progress
- completed -> delivered

promised_at, completed_at, delivered_at ocurren en forma consecutiva (no hay un completed anterior a un promised), todos ocurren después del estado "approved".

## ServiceOrderItems

Se describen cada uno de los renglones de la factura. No hay un catálogo de items, se deben dejar campos para llenar.

## CustomerNotes

Además de la función que ya tenía, se pueden guardar registros sobre una orden, siempre que service_order_id no esté en nulo. Esto servirá para tener todas las notas del cliente, sin importar si es de una interacción normal o es al respecto de una orden.

# Requerimiento

Hay varios puntos de entrada para las órdenes:

- **Resource para ServiceOrder**. En este se selecciona al Customer y luego se selecciona un Vehicle propiedad del Customer.
- **Customer -> Vehicle**. Se selecciona un Customer, luego un Vehicle de su RelationManager con Vehicle y se crea la orden de servicio. En el Vehicle se muestran todas las órdenes de servicio previas.
- **Customer -> ServiceOrder**. Con un resource manager que despliegue todas las órdenes del cliente, o que permita crear una. En este caso, se debe seleccionar un vehículo que sea propiedad del cliente.

## ServiceOrderResource

ServiceOrderResource

Página de listado:
|Columna|Información|
|-------|-----------|
|Folio|Número de orden|
|Cliente|Nombre|
|Vehículo|Marca, modelo y año|
|Ingreso|Fecha de recepción|
|Entrega|prometida	Fecha|
|Responsable|Mecánico asignado|
|Estado|Estado actual|
|Total|Importe|

Filtros:
- Estado.
- Fecha de ingreso.
- Fecha prometida.
- Responsable.
- Cliente.
- Vehículo.

Acciones:
- Ver orden.
- Editar orden.
- Cambiar estado.
- Registrar nota.
- Imprimir orden.

## Controles

1. Aislamiento por tenant: todas las órdenes deben pertenecer al taller autenticado. No basta con filtrar el Resource; también hay que validar las relaciones al guardar.
2. Correspondencia cliente-vehículo: el vehículo seleccionado debe pertenecer al cliente seleccionado y ambos deben pertenecer al mismo tenant.
3. Historial: no permitir eliminar una orden que ya tenga trabajos registrados o haya sido entregada. Preferiría cancelarla.
4. Importes: los totales deben calcularse en el servidor, nunca confiar en los valores enviados por el formulario.
5. Estados: controlar las transiciones permitidas. Por ejemplo, no permitir pasar directamente de received a delivered.
6. Auditoría: registrar quién realizó los cambios de estado.
7. Folio: generar el número de orden automáticamente después de crear el registro. Una opción sencilla es OS-000123, utilizando el ID de la orden.

## Adicionalmente

Deberás crear los factories y seeders que sean congruentes con el trabajo que se está realizando.