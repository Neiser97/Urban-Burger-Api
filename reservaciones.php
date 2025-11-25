const express = require('express');
const router = express.Router();

// Almacenamiento temporal para reservas (simulación DB)
let reservas = [];
let nextId = 100;

/**
 * @route POST /api/reservaciones
 * @description Crea una nueva solicitud de reserva.
 */
router.post('/', (req, res) => {
    const { nombre, email, telefono, fecha, hora, personas, notas } = req.body;

    // Validación básica de campos requeridos
    if (!nombre || !email || !fecha || !hora || !personas) {
        return res.status(400).json({ mensaje: 'Error: Faltan campos obligatorios para la reserva.' });
    }

    const nuevaReserva = {
        id_reserva: nextId++,
        nombre_cliente: nombre,
        email_cliente: email,
        telefono_cliente: telefono,
        fecha_reserva: fecha,
        hora_reserva: hora,
        numero_personas: personas,
        notas: notas || '',
        estado: 'Pendiente', // Estado inicial
        timestamp: new Date().toISOString()
    };

    reservas.push(nuevaReserva);

    console.log('✅ Nueva reserva registrada:', nuevaReserva);
    res.status(201).json({
        id_reserva: nuevaReserva.id_reserva,
        mensaje: 'Reserva creada exitosamente. Estado: Pendiente de confirmación.',
        datos_enviados: nuevaReserva
    });
});

module.exports = router;