output "alb_dns_name" {
  value = aws_lb.this.dns_name
}

output "alb_arn" {
  value = aws_lb.this.arn
}

output "target_group_arn" {
  value = aws_lb_target_group.app.arn
}

output "alb_arn_suffix" {
  description = "Short-form ARN suffix (e.g. app/assignment-alb/xxxxx) required as a CloudWatch metric dimension."
  value       = aws_lb.this.arn_suffix
}

output "target_group_arn_suffix" {
  description = "Short-form ARN suffix (e.g. targetgroup/assignment-tg/xxxxx) required as a CloudWatch metric dimension."
  value       = aws_lb_target_group.app.arn_suffix
}