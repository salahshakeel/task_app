<?php

namespace App\Http\Controllers\Api;

use OpenApi\Annotations as OA;


/**
 * @OA\Info(
 *     title="Task Management API",
 *     version="1.0.0",
 *     description="REST API for managing tasks, statuses, and corrective actions"
 * )
 *
 * @OA\Tag(
 *     name="Tasks",
 *     description="Task management endpoints"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="sanctum",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *     description="Enter your Sanctum token"
 * )
 */

class OpenApi{}