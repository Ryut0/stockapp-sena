<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('categorias')) {
            Schema::table('categorias', function (Blueprint $table) {
                if (!Schema::hasColumn('categorias', 'nombre')) {
                    $table->string('nombre', 100)->nullable();
                }
                if (!Schema::hasColumn('categorias', 'descripcion')) {
                    $table->string('descripcion', 500)->nullable();
                }
            });
        }

        if (Schema::hasTable('subcategorias')) {
            Schema::table('subcategorias', function (Blueprint $table) {
                if (!Schema::hasColumn('subcategorias', 'nombre')) {
                    $table->string('nombre', 100)->nullable();
                }
                if (!Schema::hasColumn('subcategorias', 'descripcion')) {
                    $table->string('descripcion', 500)->nullable();
                }
                if (!Schema::hasColumn('subcategorias', 'categoria_id')) {
                    $table->foreignId('categoria_id')->nullable()->constrained('categorias');
                }
            });
        }

        if (Schema::hasTable('productos')) {
            Schema::table('productos', function (Blueprint $table) {
                if (!Schema::hasColumn('productos', 'nombre')) {
                    $table->string('nombre', 150)->nullable();
                }
                if (!Schema::hasColumn('productos', 'referencia')) {
                    $table->string('referencia', 50)->nullable();
                }
                if (!Schema::hasColumn('productos', 'subcategoria_id')) {
                    $table->foreignId('subcategoria_id')->nullable()->constrained('subcategorias');
                }
                if (!Schema::hasColumn('productos', 'stock_actual')) {
                    $table->integer('stock_actual')->default(0);
                }
                if (!Schema::hasColumn('productos', 'stock_minimo')) {
                    $table->integer('stock_minimo')->default(0);
                }
                if (!Schema::hasColumn('productos', 'precio_compra')) {
                    $table->decimal('precio_compra', 12, 2)->default(0);
                }
                if (!Schema::hasColumn('productos', 'precio_venta')) {
                    $table->decimal('precio_venta', 12, 2)->default(0);
                }
                if (!Schema::hasColumn('productos', 'estado')) {
                    $table->boolean('estado')->default(true);
                }
            });
        }

        if (Schema::hasTable('proveedores')) {
            Schema::table('proveedores', function (Blueprint $table) {
                if (!Schema::hasColumn('proveedores', 'nombre')) {
                    $table->string('nombre', 150)->nullable();
                }
                if (!Schema::hasColumn('proveedores', 'nit')) {
                    $table->string('nit', 20)->nullable();
                }
                if (!Schema::hasColumn('proveedores', 'telefono')) {
                    $table->string('telefono', 20)->nullable();
                }
                if (!Schema::hasColumn('proveedores', 'ciudad')) {
                    $table->string('ciudad', 80)->nullable();
                }
                if (!Schema::hasColumn('proveedores', 'email')) {
                    $table->string('email', 100)->nullable();
                }
            });
        }

        if (Schema::hasTable('entradas')) {
            Schema::table('entradas', function (Blueprint $table) {
                if (!Schema::hasColumn('entradas', 'proveedor_id')) {
                    $table->foreignId('proveedor_id')->nullable()->constrained('proveedores');
                }
                if (!Schema::hasColumn('entradas', 'fecha')) {
                    $table->date('fecha')->nullable();
                }
                if (!Schema::hasColumn('entradas', 'observaciones')) {
                    $table->string('observaciones', 500)->nullable();
                }
                if (!Schema::hasColumn('entradas', 'total')) {
                    $table->decimal('total', 12, 2)->default(0);
                }
                if (!Schema::hasColumn('entradas', 'user_id')) {
                    $table->foreignId('user_id')->nullable()->constrained('users');
                }
            });
        }

        if (Schema::hasTable('salidas')) {
            Schema::table('salidas', function (Blueprint $table) {
                if (!Schema::hasColumn('salidas', 'fecha')) {
                    $table->date('fecha')->nullable();
                }
                if (!Schema::hasColumn('salidas', 'cliente_nombre')) {
                    $table->string('cliente_nombre', 150)->nullable();
                }
                if (!Schema::hasColumn('salidas', 'cliente_documento')) {
                    $table->string('cliente_documento', 20)->nullable();
                }
                if (!Schema::hasColumn('salidas', 'observaciones')) {
                    $table->string('observaciones', 500)->nullable();
                }
                if (!Schema::hasColumn('salidas', 'total')) {
                    $table->decimal('total', 12, 2)->default(0);
                }
                if (!Schema::hasColumn('salidas', 'user_id')) {
                    $table->foreignId('user_id')->nullable()->constrained('users');
                }
            });
        }

        if (Schema::hasTable('movimientos')) {
            Schema::table('movimientos', function (Blueprint $table) {
                if (!Schema::hasColumn('movimientos', 'producto_id')) {
                    $table->foreignId('producto_id')->nullable()->constrained('productos');
                }
                if (!Schema::hasColumn('movimientos', 'tipo')) {
                    $table->string('tipo', 20)->nullable();
                }
                if (!Schema::hasColumn('movimientos', 'cantidad')) {
                    $table->integer('cantidad')->default(0);
                }
                if (!Schema::hasColumn('movimientos', 'stock_antes')) {
                    $table->integer('stock_antes')->default(0);
                }
                if (!Schema::hasColumn('movimientos', 'stock_despues')) {
                    $table->integer('stock_despues')->default(0);
                }
                if (!Schema::hasColumn('movimientos', 'referencia_tipo')) {
                    $table->string('referencia_tipo', 30)->nullable();
                }
                if (!Schema::hasColumn('movimientos', 'referencia_id')) {
                    $table->unsignedBigInteger('referencia_id')->nullable();
                }
                if (!Schema::hasColumn('movimientos', 'user_id')) {
                    $table->foreignId('user_id')->nullable()->constrained('users');
                }
            });
        }

        if (Schema::hasTable('entrada_producto')) {
            Schema::table('entrada_producto', function (Blueprint $table) {
                if (!Schema::hasColumn('entrada_producto', 'entrada_id')) {
                    $table->foreignId('entrada_id')->nullable()->constrained('entradas');
                }
                if (!Schema::hasColumn('entrada_producto', 'producto_id')) {
                    $table->foreignId('producto_id')->nullable()->constrained('productos');
                }
                if (!Schema::hasColumn('entrada_producto', 'cantidad')) {
                    $table->integer('cantidad')->default(0);
                }
                if (!Schema::hasColumn('entrada_producto', 'precio_unitario')) {
                    $table->decimal('precio_unitario', 12, 2)->default(0);
                }
            });
        }

        if (Schema::hasTable('salida_producto')) {
            Schema::table('salida_producto', function (Blueprint $table) {
                if (!Schema::hasColumn('salida_producto', 'salida_id')) {
                    $table->foreignId('salida_id')->nullable()->constrained('salidas');
                }
                if (!Schema::hasColumn('salida_producto', 'producto_id')) {
                    $table->foreignId('producto_id')->nullable()->constrained('productos');
                }
                if (!Schema::hasColumn('salida_producto', 'cantidad')) {
                    $table->integer('cantidad')->default(0);
                }
                if (!Schema::hasColumn('salida_producto', 'precio_unitario')) {
                    $table->decimal('precio_unitario', 12, 2)->default(0);
                }
            });
        }
    }

    public function down(): void
    {
        // No se revierten columnas agregadas para evitar perdida de datos.
    }
};
