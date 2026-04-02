<?php
/**
 * This file is part of Duang framework.
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the MIT-LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @author    公子露<moralbodhi@gmail.com>
 * @copyright N+ LAB<TIMESCENTER>
 * @link      http://cloud.timescenter.ncn/
 * @license   http://www.opensource.org/licenses/mit-license.php MIT License
 */
namespace Duang\exception;

use Duang\Http\Request;
use Duang\Http\Response;
use Throwable;
use Duang\Exception\ExceptionHandler;

/**
 * Class Handler
 * @package Duang\exception
 */
class Handler extends ExceptionHandler
{
    public $dontReport = [
        BusinessException::class,
    ];

    public function report(Throwable $exception)
    {
        parent::report($exception);
    }

    public function render(Request $request, Throwable $exception) : Response
    {
        return parent::render($request, $exception);
    }

}