const express = require('express');
const router = express.Router();

// Datos de ejemplo simulando una base de datos
const menu = [
    { id: 1, nombre: 'Hamburguesa Clásica', descripcion: 'Carne jugosa, lechuga fresca, tomate...', precio: 15.50, categoria: 'Hamburguesa', url_imagen: 'IMAGENES/imagen1.jpg' },
    { id: 2, nombre: 'Hamburguesa Tocino y Queso', descripcion: 'Doble carne, doble queso, el doble de sabor.', precio: 22.00, categoria: 'Hamburguesa', url_imagen: 'IMAGENES/imagen5.png' },
    { id: 3, nombre: 'Coca Cola', descripcion: 'Refrescante y clásica.', precio: 3.00, categoria: 'Bebida', url_imagen: 'IMAGENES/bebida1.png' },
    { id: 4, nombre: 'Combo Clásico', descripcion: 'H. Clásica + Papas fritas + Bebida.', precio: 19.50, categoria: 'Combo', url_imagen: 'IMAGENES/combo1.jpg' },
];

/**
 * @route GET /api/productos
 * @description Obtiene la lista completa de productos del menú.
 */
router.get('/', (req, res) => {
    res.status(200).json(menu);
});

/**
 * @route GET /api/productos/categoria/:cat
 * @description Obtiene productos filtrados por categoría.
 */
router.get('/categoria/:cat', (req, res) => {
    const categoria = req.params.cat;
    const filtrados = menu.filter(p => p.categoria.toLowerCase() === categoria.toLowerCase());
    
    if (filtrados.length > 0) {
        res.status(200).json(filtrados);
    } else {
        res.status(404).json({ mensaje: 'Categoría no encontrada.' });
    }
});

module.exports = router;