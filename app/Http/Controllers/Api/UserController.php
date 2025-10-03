/**
 * @OA\Get(
 *     path="/api/users",
 *     summary="Get list of users",
 *     tags={"Users"},
 *     @OA\Response(
 *         response=200,
 *         description="Success"
 *     )
 * )
 */
public function index()
{
    return User::all();
}
