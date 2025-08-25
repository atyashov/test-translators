using Microsoft.AspNetCore.Mvc;
using Microsoft.EntityFrameworkCore;
using System;
using System.Linq;

[ApiController]
[Route("[controller]")]
public class TranslatorsController : ControllerBase
{
    private readonly AppDbContext _context;

    public TranslatorsController(AppDbContext context)
    {
        _context = context;
    }

    [HttpGet("availability")]
    public IActionResult CheckTranslatorAvailability()
    {
        bool isWeekend = DateTime.Today.DayOfWeek == DayOfWeek.Saturday || DateTime.Today.DayOfWeek == DayOfWeek.Sunday;

        var query = _context.Translators
            .Where(t => !isWeekend || t.IsWeekendWorker == false) // Проверяем условие для выходных
            .Where(t => !_context.TaskTranslators
                .Any(tt => tt.TranslatorId == t.Id &&
                           _context.Tasks.Any(task => task.Id == tt.TaskId && task.Status == 1) // Статус 1 - в работе
                )
            );

        bool hasAvailableTranslators = query.Any();

        if (hasAvailableTranslators)
        {
            return Ok("есть свободные переводчики");
        }
        else
        {
            return Ok("свободных переводчиков нет");
        }
    }
}