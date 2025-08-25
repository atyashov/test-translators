public class Translator
{
    public int Id { get; set; }
    public string Name { get; set; }
    public bool IsWeekendWorker { get; set; }
    public ICollection<TaskTranslator> TaskTranslators { get; set; }
}